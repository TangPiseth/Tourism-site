<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Province;
use Illuminate\Http\Request;

class AccommodationController extends Controller
{
    public function index(Request $request)
    {
        $accommodations = Accommodation::query()
            ->with('province')
            ->when($request->search, function($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%')
                      ->orWhere('description', 'like', '%'.$request->search.'%');
            })
            ->when($request->price, function($query) use ($request) {
                $query->orderBy('price_per_night', $request->price);
            })
            ->when($request->rating, function($query) use ($request) {
                $query->where('rating', '>=', $request->rating);
            })
            ->when($request->province, function($query) use ($request) {
                $query->whereHas('province', function($q) use ($request) {
                    $q->where('id', $request->province);
                });
            })
            ->get();

        $provinces = Province::all();
        
        return view('accommodations.index', compact('accommodations', 'provinces'));
    }

    public function show(Accommodation $accommodation)
    {
        // Load reviews for this accommodation
        $reviews = $accommodation->reviews()->inRandomOrder()->take(6)->get();
        $avgRating = $accommodation->reviews()->avg('rating');
        $reviewCount = $accommodation->reviews()->count();

        return view('accommodations.show', compact('accommodation', 'reviews', 'avgRating', 'reviewCount'));
    }
}