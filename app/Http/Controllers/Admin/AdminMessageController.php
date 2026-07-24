<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminMessageController extends Controller
{
    public function index(Request $request)
    {
        $messages = ContactMessage::when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.messages.index', compact('messages'));
    }

    public function show(ContactMessage $message)
    {
        if ($message->status === 'new') {
            $message->update(['status' => 'read']);
        }
        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, ContactMessage $message)
    {
        $data = $request->validate(['reply_message' => ['required', 'string', 'min:10', 'max:2000']]);

        Mail::raw($data['reply_message'], function ($mail) use ($message) {
            $mail->to($message->email, $message->name)
                ->subject('Balasan Explore Pati: '.$message->subject);
        });

        $message->update([
            'reply_message' => $data['reply_message'],
            'status' => 'replied',
            'replied_at' => now(),
        ]);

        return back()->with('success', 'Balasan berhasil diproses. Jika MAIL masih log, isi email masuk ke storage/logs/laravel.log.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
