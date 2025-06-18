<?php

namespace App\Http\Controllers;

use App\Models\Province;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function index(Request $request)
    {
        $provinces = Province::query()
            ->when($request->search, function($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%')
                      ->orWhere('highlights', 'like', '%'.$request->search.'%');
            })
            ->when($request->population, function($query) use ($request) {
                $query->orderBy('population', $request->population);
            })
            ->when($request->rating, function($query) use ($request) {
                $query->where('visitor_rating', '>=', $request->rating);
            })
            ->get();

        return view('provinces.index', compact('provinces'));
    }

    public function show(Province $province)
    {
        // Load reviews for this province
        $reviews = $province->reviews()->inRandomOrder()->take(6)->get();
        $avgRating = $province->reviews()->avg('rating');
        $reviewCount = $province->reviews()->count();

        return view('provinces.show', compact('province', 'reviews', 'avgRating', 'reviewCount'));
    }
}