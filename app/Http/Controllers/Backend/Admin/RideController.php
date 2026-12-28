<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Ride;
use App\Models\RideStatusLog;
use App\Models\User;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RideController extends Controller
{
    public function index()
    {
        $vehicleTypes = VehicleType::where('is_active', 1)->get();
        $locations    = Location::orderBy('label_bn')->get();
        $passengers   = User::where('role', 'rider_passenger')->where('status', 'active')->get();
        $drivers      = User::where('role', 'driver')->where('status', 'active')->get();

        return view('Backend.Admin.rides.index', compact(
            'vehicleTypes',
            'locations',
            'passengers',
            'drivers'
        ));
    }

    public function dashboardData(Request $request)
    {
        $status = $request->get('status');

        $stats = [
            'total_rides'     => Ride::count(),
            'active_rides'    => Ride::whereIn('status', ['searching', 'accepted', 'ongoing'])->count(),
            'completed_rides' => Ride::where('status', 'completed')->count(),
            'cancelled_rides' => Ride::where('status', 'cancelled')->count(),
            'active_drivers'  => User::where('role', 'driver')->where('status', 'active')->count(),
            'revenue_bdt'     => number_format((float) Ride::where('status', 'completed')
                ->selectRaw('COALESCE(SUM(COALESCE(final_fare, estimated_fare)), 0) as total')
                ->value('total'), 2),
        ];

        $query = Ride::with(['passenger', 'driver', 'vehicleType'])->latest('id');

        if ($status && in_array($status, ['quoted', 'searching', 'accepted', 'ongoing', 'completed', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        $rides = $query->limit(20)->get()->map(function ($ride) {
            return [
                'id'              => $ride->id,
                'ride_code'       => $ride->ride_code,
                'passenger_name'  => optional($ride->passenger)->full_name ?? 'N/A',
                'driver_name'     => optional($ride->driver)->full_name ?? 'Unassigned',
                'vehicle_name'    => optional($ride->vehicleType)->name_bn ?? 'N/A',
                'pickup_address'  => $ride->pickup_address,
                'dropoff_address' => $ride->dropoff_address,
                'distance_km'     => $ride->distance_km,
                'estimated_fare'  => number_format((float) $ride->estimated_fare, 2),
                'final_fare'      => $ride->final_fare !== null ? number_format((float) $ride->final_fare, 2) : null,
                'payment_method'  => $ride->payment_method,
                'payment_status'  => $ride->payment_status,
                'status'          => $ride->status,
                'created_at'      => optional($ride->created_at)->format('d M, h:i A'),
            ];
        });

        return response()->json([
            'stats' => $stats,
            'rides' => $rides,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'passenger_id'    => 'required|exists:users,id',
            'driver_id'       => 'nullable|exists:users,id',
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
            'pickup_address'  => 'required|string|max:255',
            'pickup_lat'      => 'required|numeric|between:-90,90',
            'pickup_lng'      => 'required|numeric|between:-180,180',
            'dropoff_address' => 'required|string|max:255',
            'dropoff_lat'     => 'required|numeric|between:-90,90',
            'dropoff_lng'     => 'required|numeric|between:-180,180',
            'distance_km'     => 'required|numeric|min:0.1',
            'duration_min'    => 'required|integer|min:1',
            'payment_method'  => 'required|in:cash,bkash,nagad,piprapay',
        ]);

        $vehicle = VehicleType::findOrFail($validated['vehicle_type_id']);

        $distanceFare  = round((float) $validated['distance_km'] * (float) $vehicle->per_km_rate, 2);
        $timeFare      = round((int) $validated['duration_min'] * (float) $vehicle->per_min_rate, 2);
        $rawFare       = (float) $vehicle->base_fare + $distanceFare + $timeFare;
        $estimatedFare = round(max($rawFare, (float) $vehicle->min_fare), 2);

        $ride = DB::transaction(function () use ($validated, $vehicle, $distanceFare, $timeFare, $estimatedFare) {
            $status = !empty($validated['driver_id']) ? 'accepted' : 'searching';

            $ride = Ride::create([
                'ride_code'          => 'PTH-' . strtoupper(Str::random(6)),
                'client_request_key' => (string) Str::uuid(),
                'passenger_id'       => $validated['passenger_id'],
                'driver_id'          => $validated['driver_id'] ?? null,
                'vehicle_type_id'    => $vehicle->id,
                'pickup_address'     => $validated['pickup_address'],
                'pickup_lat'         => $validated['pickup_lat'],
                'pickup_lng'         => $validated['pickup_lng'],
                'dropoff_address'    => $validated['dropoff_address'],
                'dropoff_lat'        => $validated['dropoff_lat'],
                'dropoff_lng'        => $validated['dropoff_lng'],
                'distance_km'        => $validated['distance_km'],
                'duration_min'       => $validated['duration_min'],
                'base_fare'          => $vehicle->base_fare,
                'distance_fare'      => $distanceFare,
                'time_fare'          => $timeFare,
                'estimated_fare'     => $estimatedFare,
                'payment_method'     => $validated['payment_method'],
                'payment_status'     => 'unpaid',
                'status'             => $status,
            ]);

            RideStatusLog::create([
                'ride_id'     => $ride->id,
                'from_status' => null,
                'to_status'   => $status,
                'changed_by'  => auth()->guard('admin')->id(),
                'note'        => 'Ride created from admin dispatch panel',
            ]);

            return $ride;
        });

        return response()->json([
            'success' => true,
            'message' => 'Ride booked successfully.',
            'ride'    => $ride,
        ], 201);
    }

    public function updateStatus(Request $request, Ride $ride)
    {
        $validated = $request->validate([
            'status'         => 'required|in:quoted,searching,accepted,ongoing,completed,cancelled',
            'driver_id'      => 'nullable|exists:users,id',
            'payment_status' => 'nullable|in:unpaid,paid,refunded',
            'note'           => 'nullable|string|max:255',
        ]);

        $fromStatus = $ride->status;
        $toStatus   = $validated['status'];

        DB::transaction(function () use ($ride, $validated, $fromStatus, $toStatus) {
            $updateData = ['status' => $toStatus];

            if (array_key_exists('driver_id', $validated)) {
                $updateData['driver_id'] = $validated['driver_id'];
            }

            if (!empty($validated['payment_status'])) {
                $updateData['payment_status'] = $validated['payment_status'];
            }

            if ($toStatus === 'completed' && $ride->final_fare === null) {
                $updateData['final_fare'] = $ride->estimated_fare;
            }

            $ride->update($updateData);

            RideStatusLog::create([
                'ride_id'     => $ride->id,
                'from_status' => $fromStatus,
                'to_status'   => $toStatus,
                'changed_by'  => auth()->guard('admin')->id(),
                'note'        => $validated['note'] ?? 'Status updated via AJAX',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Ride status updated.',
            'status'  => $ride->status,
        ]);
    }
}
