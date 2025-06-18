<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attraction;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Add this

class AttractionController extends Controller
{
    // Index (already working)
    public function index() {
        $attractions = Attraction::with('province')->get();
        return view('admin.attractions.index', compact('attractions'));
    }

    // Create Form
    public function create() {
        $provinces = Province::all();
        return view('admin.attractions.create', compact('provinces'));
    }

    // Store New Attraction
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'province_id' => 'required|exists:provinces,id',
        'type' => 'required|string',
        'description' => 'required|string',
        'entry_fee' => 'required|numeric',
        'opening_hours' => 'required|string',
        'visitor_rating' => 'required|numeric|between:0,5',
        'tips' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ]);
        
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('attractions', 'public');
        $validated['image_path'] = $path;
    }

    Attraction::create($validated);
    return redirect()->route('admin.attractions.index');
}


    // Edit Form
    public function edit(Attraction $attraction) {
        $provinces = Province::all();
        return view('admin.attractions.edit', compact('attraction', 'provinces'));
    }

    // Update Attraction
    public function update(Request $request, Attraction $attraction)
{
    $validated = $request->validate([
        // Same as store()
        'name' => 'required|string|max:255',
        'province_id' => 'required|exists:provinces,id',
        'type' => 'required|string',
        'description' => 'required|string',
        'entry_fee' => 'required|numeric',
        'opening_hours' => 'required|string',
        'visitor_rating' => 'required|numeric|between:0,5',
        'tips' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    // Handle image update
    if ($request->hasFile('image')) {
        // Delete old image
        if ($attraction->image_path) {
            Storage::delete($attraction->image_path);
        }
        
        $path = $request->file('image')->store('attractions', 'public');
        $validated['image_path'] = $path;
    }

    $attraction->update($validated);
    return redirect()->route('admin.attractions.index');
}

    // Delete Attraction
    public function destroy(Attraction $attraction) {
        $attraction->delete();
        return redirect()->route('admin.attractions.index');
    }
}