<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\RideStatusLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RideController extends Controller
{
    public function index()
    {
        $drivers = User::where('role', 'driver')
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'phone']);

        return view('Backend.Pages.Rides.index', compact('drivers'));
    }

    public function listData(Request $request)
    {
        $query = Ride::with(['passenger', 'driver', 'vehicleType'])->latest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->get('payment_status'));
        }

        if ($request->filled('search')) {
            $s = trim($request->get('search'));
            $query->where(function ($q) use ($s) {
                $q->where('ride_code', 'like', "%{$s}%")
                  ->orWhere('pickup_address', 'like', "%{$s}%")
                  ->orWhere('dropoff_address', 'like', "%{$s}%");
            });
        }

        $rides = $query->limit(50)->get()->map(function ($ride) {
            $fare = $ride->final_fare ?? $ride->estimated_fare;

            return [
                'id'              => $ride->id,
                'ride_code'       => $ride->ride_code,
                'created_at'      => optional($ride->created_at)->format('Y-m-d H:i:s'),
                'pickup_address'  => $ride->pickup_address,
                'pickup_lat'      => $ride->pickup_lat,
                'pickup_lng'      => $ride->pickup_lng,
                'dropoff_address' => $ride->dropoff_address,
                'dropoff_lat'     => $ride->dropoff_lat,
                'dropoff_lng'     => $ride->dropoff_lng,
                'distance_km'     => number_format((float) $ride->distance_km, 2),
                'duration_min'    => (int) $ride->duration_min,
                'vehicle_name'    => optional($ride->vehicleType)->name_bn ?? 'N/A',
                'fare'            => number_format((float) $fare, 2),
                'payment_method'  => strtoupper((string) $ride->payment_method),
                'driver_id'       => $ride->driver_id,
                'status'          => $ride->status,
                'payment_status'  => $ride->payment_status,
            ];
        });

        return response()->json([
            'success' => true,
            'rides'   => $rides,
        ]);
    }

    public function assignDriver(Request $request, Ride $ride)
    {
        $validated = $request->validate([
            'driver_id' => 'nullable|exists:users,id',
        ]);

        $fromStatus = $ride->status;
        $driverId   = $validated['driver_id'] ?? null;

        DB::transaction(function () use ($ride, $driverId, $fromStatus) {
            $newStatus = $driverId && in_array($ride->status, ['quoted', 'searching'], true)
                ? 'accepted'
                : $ride->status;

            $ride->update([
                'driver_id' => $driverId,
                'status'    => $newStatus,
            ]);

            RideStatusLog::create([
                'ride_id'     => $ride->id,
                'from_status' => $fromStatus,
                'to_status'   => $newStatus,
                'changed_by'  => auth()->guard('admin')->id(),
                'note'        => $driverId ? "Driver #{$driverId} assigned" : 'Driver unassigned',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'ড্রাইভার অ্যাসাইন আপডেট হয়েছে।',
        ]);
    }

    public function updateControl(Request $request, Ride $ride)
    {
        $validated = $request->validate([
            'status'         => 'required|in:quoted,searching,accepted,ongoing,completed,cancelled',
            'payment_status' => 'required|in:unpaid,paid,refunded',
        ]);

        $fromStatus = $ride->status;
        $toStatus   = $validated['status'];

        DB::transaction(function () use ($ride, $validated, $fromStatus, $toStatus) {
            $update = [
                'status'         => $toStatus,
                'payment_status' => $validated['payment_status'],
            ];

            if ($toStatus === 'completed' && $ride->final_fare === null) {
                $update['final_fare'] = $ride->estimated_fare;
            }

            $ride->update($update);

            RideStatusLog::create([
                'ride_id'     => $ride->id,
                'from_status' => $fromStatus,
                'to_status'   => $toStatus,
                'changed_by'  => auth()->guard('admin')->id(),
                'note'        => "Status: {$toStatus}, Payment: {$validated['payment_status']}",
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'স্ট্যাটাস ও পেমেন্ট সেভ হয়েছে।',
        ]);
    }
}
