<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleTypeController extends Controller
{
    public function index()
    {
        return view('Backend.Pages.Vehicles.index');
    }

    public function listData(Request $request)
    {
        $query = VehicleType::orderBy('id');

        if ($request->filled('search')) {
            $s = trim($request->get('search'));
            $query->where(function ($q) use ($s) {
                $q->where('code', 'like', "%{$s}%")
                  ->orWhere('name_bn', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', (int) $request->get('status'));
        }

        $vehicles = $query->get()->map(function ($v) {
            return [
                'id'           => $v->id,
                'code'         => $v->code,
                'name_bn'      => $v->name_bn,
                'base_fare'    => number_format((float) $v->base_fare, 2, '.', ''),
                'per_km_rate'  => number_format((float) $v->per_km_rate, 2, '.', ''),
                'per_min_rate' => number_format((float) $v->per_min_rate, 2, '.', ''),
                'min_fare'     => number_format((float) $v->min_fare, 2, '.', ''),
                'eta_min'      => (int) $v->eta_min,
                'seats'        => (int) $v->seats,
                'is_active'    => (int) $v->is_active,
            ];
        });

        return response()->json([
            'success'  => true,
            'vehicles' => $vehicles,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'         => 'required|string|max:40|unique:vehicle_types,code',
            'name_bn'      => 'required|string|max:120',
            'base_fare'    => 'required|numeric|min:0',
            'per_km_rate'  => 'required|numeric|min:0',
            'per_min_rate' => 'required|numeric|min:0',
            'min_fare'     => 'required|numeric|min:0',
            'eta_min'      => 'required|integer|min:1|max:120',
            'seats'        => 'required|integer|min:1|max:20',
            'is_active'    => 'nullable|boolean',
        ]);

        $vehicle = VehicleType::create([
            'code'         => strtolower(trim($validated['code'])),
            'name_bn'      => trim($validated['name_bn']),
            'base_fare'    => $validated['base_fare'],
            'per_km_rate'  => $validated['per_km_rate'],
            'per_min_rate' => $validated['per_min_rate'],
            'min_fare'     => $validated['min_fare'],
            'eta_min'      => $validated['eta_min'],
            'seats'        => $validated['seats'],
            'is_active'    => $request->boolean('is_active', true) ? 1 : 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle & fare rate created.',
            'vehicle' => $vehicle,
        ], 201);
    }

    public function update(Request $request, VehicleType $vehicleType)
    {
        $validated = $request->validate([
            'code'         => 'required|string|max:40|unique:vehicle_types,code,' . $vehicleType->id,
            'name_bn'      => 'required|string|max:120',
            'base_fare'    => 'required|numeric|min:0',
            'per_km_rate'  => 'required|numeric|min:0',
            'per_min_rate' => 'required|numeric|min:0',
            'min_fare'     => 'required|numeric|min:0',
            'eta_min'      => 'required|integer|min:1|max:120',
            'seats'        => 'required|integer|min:1|max:20',
            'is_active'    => 'nullable|boolean',
        ]);

        $vehicleType->update([
            'code'         => strtolower(trim($validated['code'])),
            'name_bn'      => trim($validated['name_bn']),
            'base_fare'    => $validated['base_fare'],
            'per_km_rate'  => $validated['per_km_rate'],
            'per_min_rate' => $validated['per_min_rate'],
            'min_fare'     => $validated['min_fare'],
            'eta_min'      => $validated['eta_min'],
            'seats'        => $validated['seats'],
            'is_active'    => $request->boolean('is_active', true) ? 1 : 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle & fare rate updated.',
            'vehicle' => $vehicleType,
        ]);
    }

    public function toggleStatus(VehicleType $vehicleType)
    {
        $vehicleType->update([
            'is_active' => $vehicleType->is_active ? 0 : 1,
        ]);

        return response()->json([
            'success'   => true,
            'message'   => 'Vehicle status updated.',
            'is_active' => (int) $vehicleType->is_active,
        ]);
    }
}
