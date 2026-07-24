<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Favorite;
use App\Models\Review;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'destinations' => Destination::count(),
            'users' => User::where('role', 'user')->count(),
            'reviews_pending' => Review::where('status', 'pending')->count(),
            'messages_new' => ContactMessage::where('status', 'new')->count(),
        ];

        $topDestinations = Destination::with('category')
            ->withCount('favorites')
            ->orderByDesc('favorites_count')
            ->take(5)
            ->get();

        $latestReviews = Review::with(['user', 'destination'])->latest()->take(5)->get();
        $latestMessages = ContactMessage::latest()->take(5)->get();
        $categories = Category::withCount('destinations')->get();

        return view('admin.dashboard', compact('stats', 'topDestinations', 'latestReviews', 'latestMessages', 'categories'));
    }
}
