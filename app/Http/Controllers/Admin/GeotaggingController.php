<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeotaggingSetting;

class GeotaggingController extends Controller
{
    public function index()
    {
        $setting = GeotaggingSetting::firstOrCreate(
            ['id' => 1],
            [
                'is_enabled' => true,
                'latitude' => config('app.office_latitude'),
                'longitude' => config('app.office_longitude'),
                'radius' => config('app.max_attendance_radius_meters'),
                'location_name' => config('company.address'),
            ]
        );

        return view('admin.geotagging.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer|min:1',
            'location_name' => 'nullable|string|max:255',
        ]);

        $setting = GeotaggingSetting::first();
        $setting->update([
            'is_enabled' => $request->has('is_enabled'),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius,
            'location_name' => $request->location_name,
        ]);

        return redirect()->back()->with('success', 'Pengaturan geotagging berhasil diperbarui.');
    }
}
