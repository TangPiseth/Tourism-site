<?php

namespace App\Http\Controllers;

use App\Models\Attraction;
use App\Models\Province;
use Illuminate\Http\Request;

class AttractionController extends Controller
{
    public function index(Request $request)
    {
        $attractions = Attraction::query()
            ->with('province')
            ->when($request->search, function($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%')
                      ->orWhere('description', 'like', '%'.$request->search.'%');
            })
            ->when($request->price, function($query) use ($request) {
                $query->orderBy('entry_fee', $request->price);
            })
            ->when($request->rating, function($query) use ($request) {
                $query->where('visitor_rating', '>=', $request->rating);
            })
            ->when($request->type, function($query) use ($request) {
                $query->where('type', $request->type);
            })
            ->when($request->province, function($query) use ($request) {
                $query->whereHas('province', function($q) use ($request) {
                    $q->where('id', $request->province);
                });
            })
            ->get();

        $provinces = Province::all();
        $types = Attraction::distinct()->pluck('type');
        
        return view('attractions.index', compact('attractions', 'provinces', 'types'));
    }

    public function show(Attraction $attraction)
    {
        // Load reviews for this attraction
        $reviews = $attraction->reviews()->inRandomOrder()->take(6)->get();
        $avgRating = $attraction->reviews()->avg('rating');
        $reviewCount = $attraction->reviews()->count();

        return view('attractions.show', compact('attraction', 'reviews', 'avgRating', 'reviewCount'));
    }
}