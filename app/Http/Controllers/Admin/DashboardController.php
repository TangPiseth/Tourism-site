<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Attraction;
use App\Models\Accommodation;
use App\Models\Province;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect('/')->with('error', 'Access denied');
        }

        // Get latest 20 activities with user relationship
        $activities = Activity::with('user') // Add this
            ->latest()
            ->take(20)
            ->get();

        return view('admin.dashboard', [
            'attractionsCount' => Attraction::count(),
            'accommodationsCount' => Accommodation::count(),
            'provincesCount' => Province::count(),
            'reviewsCount' => Review::count(),
            'usersCount' => User::count(),
            'activities' => $activities, // Now properly defined
        ]);
    }
}