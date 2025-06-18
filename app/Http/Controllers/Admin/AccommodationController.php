<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AccommodationController extends Controller
{
    public function index()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect('/')->with('error', 'Access denied');
        }

        $accommodations = Accommodation::with('province')->get();
        return view('admin.accommodations.index', compact('accommodations'));
    }

    public function create()
    {
        $provinces = Province::all();
        return view('admin.accommodations.create', compact('provinces'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'province_id' => 'required|exists:provinces,id',
            'price_per_night' => 'required|numeric|min:0',
            'rating' => 'required|numeric|between:0,5',
            'amenities' => 'required|string',
            'description' => 'required|string',
            'tips' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:20480',
        ]);

        // Handle image upload
        $path = $request->file('image')->store('accommodations', 'public');
        $validated['image_path'] = $path;

        Accommodation::create($validated);
        return redirect()->route('admin.accommodations.index')->with('success', 'Accommodation created!');
    }

    public function edit(Accommodation $accommodation)
    {
        $provinces = Province::all();
        return view('admin.accommodations.edit', compact('accommodation', 'provinces'));
    }

    public function update(Request $request, Accommodation $accommodation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'province_id' => 'required|exists:provinces,id',
            'price_per_night' => 'required|numeric|min:0',
            'rating' => 'required|numeric|between:0,5',
            'amenities' => 'required|string',
            'description' => 'required|string',
            'tips' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle image update
        if ($request->hasFile('image')) {
            Storage::delete('public/' . $accommodation->image_path);
            $path = $request->file('image')->store('accommodations', 'public');
            $validated['image_path'] = $path;
        }

        $accommodation->update($validated);
        return redirect()->route('admin.accommodations.index')->with('success', 'Accommodation updated!');
    }

    public function destroy(Accommodation $accommodation)
    {
        // Delete associated image
        Storage::delete('public/' . $accommodation->image_path);
        $accommodation->delete();
        return redirect()->route('admin.accommodations.index')->with('success', 'Accommodation deleted!');
    }
}