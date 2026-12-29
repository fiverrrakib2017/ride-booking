<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        return view('Backend.Pages.Locations.index');
    }

    public function listData(Request $request)
    {
        $query = Location::orderByDesc('id');

        if ($request->filled('search')) {
            $s = trim($request->get('search'));
            $query->where(function ($q) use ($s) {
                $q->where('label_bn', 'like', "%{$s}%")
                  ->orWhere('area_name', 'like', "%{$s}%");
            });
        }

        if ($request->filled('area')) {
            $query->where('area_name', $request->get('area'));
        }

        $locations = $query->get()->map(function ($loc) {
            return [
                'id'        => $loc->id,
                'label_bn'  => $loc->label_bn,
                'area_name' => $loc->area_name,
                'lat'       => number_format((float) $loc->lat, 6, '.', ''),
                'lng'       => number_format((float) $loc->lng, 6, '.', ''),
            ];
        });

        $areas = Location::whereNotNull('area_name')
            ->where('area_name', '!=', '')
            ->distinct()
            ->orderBy('area_name')
            ->pluck('area_name');

        return response()->json([
            'success'   => true,
            'locations' => $locations,
            'areas'     => $areas,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label_bn'  => 'required|string|max:160',
            'area_name' => 'nullable|string|max:120',
            'lat'       => 'required|numeric|between:-90,90',
            'lng'       => 'required|numeric|between:-180,180',
        ]);

        $location = Location::create([
            'label_bn'  => trim($validated['label_bn']),
            'area_name' => isset($validated['area_name']) ? trim($validated['area_name']) : null,
            'lat'       => $validated['lat'],
            'lng'       => $validated['lng'],
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Location / zone added.',
            'location' => $location,
        ], 201);
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'label_bn'  => 'required|string|max:160',
            'area_name' => 'nullable|string|max:120',
            'lat'       => 'required|numeric|between:-90,90',
            'lng'       => 'required|numeric|between:-180,180',
        ]);

        $location->update([
            'label_bn'  => trim($validated['label_bn']),
            'area_name' => isset($validated['area_name']) ? trim($validated['area_name']) : null,
            'lat'       => $validated['lat'],
            'lng'       => $validated['lng'],
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Location / zone updated.',
            'location' => $location,
        ]);
    }

    public function destroy(Location $location)
    {
        $location->delete();

        return response()->json([
            'success' => true,
            'message' => 'Location / zone deleted.',
        ]);
    }
}
