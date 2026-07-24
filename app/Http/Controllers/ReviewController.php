<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Destination;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Destination $destination)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        Review::updateOrCreate(
            ['user_id' => Auth::id(), 'destination_id' => $destination->id],
            ['rating' => $data['rating'], 'comment' => $data['comment'], 'status' => 'pending']
        );

        Activity::create([
            'user_id' => Auth::id(),
            'type' => 'send_review',
            'description' => 'Mengirim review untuk '.$destination->name,
            'destination_id' => $destination->id,
        ]);

        return back()->with('success', 'Review berhasil dikirim dan menunggu persetujuan admin.');
    }
}
