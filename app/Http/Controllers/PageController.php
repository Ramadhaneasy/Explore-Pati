<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Gallery;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function home()
    {
        $categories = Category::withCount(['destinations' => fn ($q) => $q->where('status', 'active')])->where('status', 'active')->get();
        $featured = Destination::with('category')->where('status', 'active')->where('is_featured', true)->latest()->take(6)->get();
        $latest = Destination::with('category')->where('status', 'active')->latest()->take(3)->get();

        return view('home', compact('categories', 'featured', 'latest'));
    }

    public function gallery()
    {
        $galleries = Gallery::with('destination')->where('status', 'active')->latest()->paginate(12);
        return view('gallery', compact('galleries'));
    }

    public function culinary()
    {
        $category = Category::where('slug', 'kuliner')->first();
        $destinations = Destination::with('category')->where('status', 'active')
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->latest()->paginate(9);

        return view('culinary', compact('destinations'));
    }

    public function routes()
    {
        $morning = Destination::with('category')->where('status', 'active')->whereHas('category', fn ($q) => $q->whereIn('slug', ['alam', 'pantai']))->take(3)->get();
        $culinary = Destination::with('category')->where('status', 'active')->whereHas('category', fn ($q) => $q->where('slug', 'kuliner'))->take(3)->get();
        $evening = Destination::with('category')->where('status', 'active')->whereHas('category', fn ($q) => $q->whereIn('slug', ['religi', 'rekreasi', 'sejarah']))->take(3)->get();

        return view('routes', compact('morning', 'culinary', 'evening'));
    }

    public function about()
    {
        return view('about');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $favorites = $user->favoriteDestinations()->with('category')->latest('favorites.created_at')->take(6)->get();
        $recommended = Destination::with('category')->where('status', 'active')->where('is_featured', true)->take(4)->get();
        $activities = $user->activities()->with('destination')->take(8)->get();

        return view('user.dashboard', compact('favorites', 'recommended', 'activities'));
    }

    public function activities()
    {
        $activities = Auth::user()->activities()->with('destination')->paginate(15);
        return view('user.activities', compact('activities'));
    }
}
