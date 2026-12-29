<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Ride;
use App\Models\RideStatusLog;
use App\Models\User;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RideBookingController extends Controller
{
    public function create()
    {
        $locations = Location::orderBy('id')->get();
        $rides = Ride::with('vehicleType')
            ->latest('id')
            ->limit(15)
            ->get();

        $passenger = User::where('role', 'rider_passenger')->orderBy('id')->first();

        return view('Frontend.Pages.Booking.index', compact(
            'locations',
            'rides',
            'passenger'
        ));
    }

    public function estimateFare(Request $request)
    {
        $validated = $request->validate([
            'pickup_lat'  => 'required|numeric|between:-90,90',
            'pickup_lng'  => 'required|numeric|between:-180,180',
            'dropoff_lat' => 'required|numeric|between:-90,90',
            'dropoff_lng' => 'required|numeric|between:-180,180',
        ]);

        $rawDistance = $this->haversineKm(
            (float) $validated['pickup_lat'],
            (float) $validated['pickup_lng'],
            (float) $validated['dropoff_lat'],
            (float) $validated['dropoff_lng']
        );

        $distanceKm  = max(0.5, round($rawDistance, 2));
        $durationMin = max(5, (int) ceil(($distanceKm / 20) * 60));

        $vehicles = VehicleType::where('is_active', 1)
            ->orderBy('id')
            ->get()
            ->map(function ($v) use ($distanceKm, $durationMin) {
                $distanceFare  = round($distanceKm * (float) $v->per_km_rate, 2);
                $timeFare      = round($durationMin * (float) $v->per_min_rate, 2);
                $estimatedFare = round(max((float) $v->base_fare + $distanceFare + $timeFare, (float) $v->min_fare), 2);

                return [
                    'id'             => $v->id,
                    'code'           => $v->code,
                    'name_bn'        => $v->name_bn,
                    'eta_min'        => $v->eta_min,
                    'seats'          => $v->seats,
                    'base_fare'      => (float) $v->base_fare,
                    'distance_fare'  => $distanceFare,
                    'time_fare'      => $timeFare,
                    'estimated_fare' => $estimatedFare,
                    'distance_km'    => $distanceKm,
                    'duration_min'   => $durationMin,
                ];
            });

        return response()->json([
            'ok'       => true,
            'vehicles' => $vehicles,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_type_id'    => 'required|exists:vehicle_types,id',
            'pickup_address'     => 'required|string|max:255',
            'pickup_lat'         => 'required|numeric|between:-90,90',
            'pickup_lng'         => 'required|numeric|between:-180,180',
            'dropoff_address'    => 'required|string|max:255',
            'dropoff_lat'        => 'required|numeric|between:-90,90',
            'dropoff_lng'        => 'required|numeric|between:-180,180',
            'payment_method'     => 'required|in:cash,bkash,nagad,piprapay',
            'client_request_key' => 'required|string|max:64',
        ]);

        $existing = Ride::where('client_request_key', $validated['client_request_key'])->first();
        if ($existing) {
            return response()->json([
                'ok'   => true,
                'ride' => $existing,
            ]);
        }

        $passenger = User::where('role', 'rider_passenger')->orderBy('id')->first();
        if (!$passenger) {
            return response()->json([
                'ok'      => false,
                'message' => 'কোনো প্যাসেঞ্জার ইউজার পাওয়া যায়নি।',
            ], 422);
        }

        $vehicle = VehicleType::findOrFail($validated['vehicle_type_id']);

        $rawDistance = $this->haversineKm(
            (float) $validated['pickup_lat'],
            (float) $validated['pickup_lng'],
            (float) $validated['dropoff_lat'],
            (float) $validated['dropoff_lng']
        );

        $distanceKm    = max(0.5, round($rawDistance, 2));
        $durationMin   = max(5, (int) ceil(($distanceKm / 20) * 60));
        $distanceFare  = round($distanceKm * (float) $vehicle->per_km_rate, 2);
        $timeFare      = round($durationMin * (float) $vehicle->per_min_rate, 2);
        $estimatedFare = round(max((float) $vehicle->base_fare + $distanceFare + $timeFare, (float) $vehicle->min_fare), 2);

        $ride = DB::transaction(function () use ($validated, $passenger, $vehicle, $distanceKm, $durationMin, $distanceFare, $timeFare, $estimatedFare) {
            $ride = Ride::create([
                'ride_code'          => 'RD-' . date('ymd') . '-' . strtoupper(Str::random(6)),
                'client_request_key' => $validated['client_request_key'],
                'passenger_id'       => $passenger->id,
                'driver_id'          => null,
                'vehicle_type_id'    => $vehicle->id,
                'pickup_address'     => $validated['pickup_address'],
                'pickup_lat'         => $validated['pickup_lat'],
                'pickup_lng'         => $validated['pickup_lng'],
                'dropoff_address'    => $validated['dropoff_address'],
                'dropoff_lat'        => $validated['dropoff_lat'],
                'dropoff_lng'        => $validated['dropoff_lng'],
                'distance_km'        => $distanceKm,
                'duration_min'       => $durationMin,
                'base_fare'          => $vehicle->base_fare,
                'distance_fare'      => $distanceFare,
                'time_fare'          => $timeFare,
                'estimated_fare'     => $estimatedFare,
                'payment_method'     => $validated['payment_method'],
                'payment_status'     => 'unpaid',
                'status'             => 'searching',
            ]);

            RideStatusLog::create([
                'ride_id'     => $ride->id,
                'from_status' => null,
                'to_status'   => 'searching',
                'changed_by'  => $passenger->id,
                'note'        => 'Booked from frontend map',
            ]);

            return $ride;
        });

        return response()->json([
            'ok'   => true,
            'ride' => $ride,
        ], 201);
    }

    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'ride_id' => 'required|exists:rides,id',
            'action'  => 'required|in:accept,start,complete,cancel',
        ]);

        $ride = Ride::findOrFail($validated['ride_id']);
        $fromStatus = $ride->status;

        $actionMap = [
            'accept'   => 'accepted',
            'start'    => 'ongoing',
            'complete' => 'completed',
            'cancel'   => 'cancelled',
        ];

        $toStatus = $actionMap[$validated['action']];

        DB::transaction(function () use ($ride, $fromStatus, $toStatus) {
            $update = ['status' => $toStatus];

            if ($toStatus === 'accepted' && $ride->driver_id === null) {
                $driver = User::where('role', 'driver')->orderBy('id')->first();
                if ($driver) {
                    $update['driver_id'] = $driver->id;
                }
            }

            if ($toStatus === 'completed' && $ride->final_fare === null) {
                $update['final_fare'] = $ride->estimated_fare;
            }

            $ride->update($update);

            RideStatusLog::create([
                'ride_id'     => $ride->id,
                'from_status' => $fromStatus,
                'to_status'   => $toStatus,
                'changed_by'  => auth()->guard('admin')->id(),
                'note'        => 'Frontend action: ' . $toStatus,
            ]);
        });

        return response()->json([
            'ok'     => true,
            'status' => $toStatus,
        ]);
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
