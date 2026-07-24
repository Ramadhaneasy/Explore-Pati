<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status', 'active')->orderBy('name')->get();
        $districts = Destination::where('status', 'active')->select('district')->distinct()->orderBy('district')->pluck('district');

        $destinations = Destination::with('category')
            ->where('status', 'active')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('district', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->category)))
            ->when($request->filled('district'), fn ($q) => $q->where('district', $request->district))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('destinations.index', compact('destinations', 'categories', 'districts'));
    }

    public function show(Destination $destination)
    {
        abort_if($destination->status !== 'active', 404);

        $destination->load(['category', 'galleries' => fn ($q) => $q->where('status', 'active'), 'approvedReviews.user']);
        $related = Destination::with('category')
            ->where('status', 'active')
            ->where('id', '!=', $destination->id)
            ->where('category_id', $destination->category_id)
            ->take(3)
            ->get();

        if (auth()->check() && auth()->user()->role === 'user') {
            Activity::create([
                'user_id' => auth()->id(),
                'type' => 'view_destination',
                'description' => 'Melihat detail destinasi '.$destination->name,
                'destination_id' => $destination->id,
            ]);
        }

        return view('destinations.show', compact('destination', 'related'));
    }
}
