<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Destination;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $destinations = Auth::user()->favoriteDestinations()->with('category')->latest('favorites.created_at')->paginate(9);
        return view('user.favorites', compact('destinations'));
    }

    public function store(Destination $destination)
    {
        Auth::user()->favorites()->firstOrCreate(['destination_id' => $destination->id]);

        Activity::create([
            'user_id' => Auth::id(),
            'type' => 'add_favorite',
            'description' => 'Menyimpan '.$destination->name.' ke daftar favorit',
            'destination_id' => $destination->id,
        ]);

        return back()->with('success', 'Destinasi berhasil disimpan ke favorit.');
    }

    public function destroy(Destination $destination)
    {
        Auth::user()->favorites()->where('destination_id', $destination->id)->delete();

        Activity::create([
            'user_id' => Auth::id(),
            'type' => 'remove_favorite',
            'description' => 'Menghapus '.$destination->name.' dari daftar favorit',
            'destination_id' => $destination->id,
        ]);

        return back()->with('success', 'Destinasi berhasil dihapus dari favorit.');
    }
}
