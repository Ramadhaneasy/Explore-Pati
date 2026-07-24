<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'email.email' => 'Email harus valid agar admin dapat menanggapi pesan Anda.',
        ]);

        ContactMessage::create($data + ['status' => 'new']);

        return back()->with('success', 'Pesan berhasil dikirim. Admin akan memeriksa email dan isi pesan terlebih dahulu.');
    }
}
