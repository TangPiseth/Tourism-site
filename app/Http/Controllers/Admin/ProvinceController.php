<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProvinceController extends Controller
{
    public function index()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect('/')->with('error', 'Access denied');
        }

        $provinces = Province::all();
        return view('admin.provinces.index', compact('provinces'));
    }

    public function create()
    {
        return view('admin.provinces.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:provinces,slug',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:20480',
            'highlights' => 'required|string',
            'climate_change_impact' => 'required|string',
            'visitor_rating' => 'required|numeric|between:0,5',
            'weather' => 'required|string',
            'travel_tips' => 'required|string',
            'transportation_options' => 'required|string',
            'local_cuisine' => 'required|string',
            'cultural_events' => 'required|string',
            'safety_tips' => 'required|string',
            'emergency_numbers' => 'required|string',
            'local_language' => 'required|string',
            'population' => 'required|integer',
        ]);

        // Handle image upload
        $path = $request->file('image')->store('provinces', 'public');
        $validated['image_path'] = $path;

        Province::create($validated);
        return redirect()->route('admin.provinces.index')->with('success', 'Province created!');
    }

    public function edit(Province $province)
    {
        return view('admin.provinces.edit', compact('province'));
    }

    public function update(Request $request, Province $province)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:provinces,slug,'.$province->id,
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:20480',
            'highlights' => 'required|string',
            'climate_change_impact' => 'required|string',
            'visitor_rating' => 'required|numeric|between:0,5',
            'weather' => 'required|string',
            'travel_tips' => 'required|string',
            'transportation_options' => 'required|string',
            'local_cuisine' => 'required|string',
            'cultural_events' => 'required|string',
            'safety_tips' => 'required|string',
            'emergency_numbers' => 'required|string',
            'local_language' => 'required|string',
            'population' => 'required|integer',
        ]);

        // Handle image update
       
    if ($request->hasFile('image')) {
        // Delete old image
        Storage::delete('public/' . $province->image_path);
        // Store new image
        $path = $request->file('image')->store('provinces', 'public');
        $validated['image_path'] = $path;
    }
    
    $province->update($validated);
    return redirect()->route('admin.provinces.index')->with('success', 'Province updated!');
}

    public function destroy(Province $province)
    {
        Storage::delete('public/' . $province->image_path);
        $province->delete();
        return redirect()->route('admin.provinces.index')->with('success', 'Province deleted!');
    }
}