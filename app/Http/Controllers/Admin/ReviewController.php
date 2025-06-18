<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Accommodation;
use App\Models\Province;
use App\Models\Attraction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
  public function index()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect('/')->with('error', 'Access denied');
        }

        // Get all reviews with their related models, including soft-deleted
        $reviews = Review::with(['reviewable' => function($query) {
            $query->withTrashed(); // Include soft-deleted items
        }])->get();
        
        return view('admin.reviews.index', compact('reviews'));
    }

    public function create()
    {
        $accommodations = Accommodation::all();
        $provinces = Province::all();
        $attractions = Attraction::all();
        
        return view('admin.reviews.create', compact('accommodations', 'provinces', 'attractions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reviewable_type' => 'required|in:App\Models\Accommodation,App\Models\Province,App\Models\Attraction',
            'reviewable_id' => 'required|integer',
            'user_name' => 'required|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|between:1,5'
        ]);

        // Find the reviewable model
        $modelClass = $validated['reviewable_type'];
        $model = $modelClass::findOrFail($validated['reviewable_id']);

        // Create the review
        $model->reviews()->create([
            'user_name' => $validated['user_name'],
            'content' => $validated['content'],
            'rating' => $validated['rating']
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review created!');
    }

    public function edit(Review $review)
    {
        $accommodations = Accommodation::all();
        $provinces = Province::all();
        $attractions = Attraction::all();
        
        return view('admin.reviews.edit', compact('review', 'accommodations', 'provinces', 'attractions'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'reviewable_type' => 'required|in:App\Models\Accommodation,App\Models\Province,App\Models\Attraction',
            'reviewable_id' => 'required|integer',
            'user_name' => 'required|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|between:1,5'
        ]);

        $review->update([
            'reviewable_type' => $validated['reviewable_type'],
            'reviewable_id' => $validated['reviewable_id'],
            'user_name' => $validated['user_name'],
            'content' => $validated['content'],
            'rating' => $validated['rating']
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review updated!');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted!');
    }
}