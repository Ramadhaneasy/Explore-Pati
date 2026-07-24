<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Review;
use App\Models\User;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminExportController extends Controller
{
    public function export(string $type): StreamedResponse
    {
        $allowed = ['destinations', 'users', 'reviews', 'messages'];
        abort_unless(in_array($type, $allowed), 404);

        $filename = 'explore-pati-'.$type.'-'.now()->format('Ymd-His').'.xls';

        return response()->streamDownload(function () use ($type) {
            echo "<table border='1'>";
            match ($type) {
                'destinations' => $this->destinations(),
                'users' => $this->users(),
                'reviews' => $this->reviews(),
                'messages' => $this->messages(),
            };
            echo "</table>";
        }, $filename, ['Content-Type' => 'application/vnd.ms-excel; charset=UTF-8']);
    }

    private function row(array $cells): void
    {
        echo '<tr>';
        foreach ($cells as $cell) {
            echo '<td>'.e((string) $cell).'</td>';
        }
        echo '</tr>';
    }

    private function destinations(): void
    {
        $this->row(['Nama', 'Kategori', 'Kecamatan', 'Status']);
        Destination::with('category')->each(fn ($item) => $this->row([$item->name, $item->category?->name, $item->district, $item->status]));
    }

    private function users(): void
    {
        $this->row(['Nama', 'Email', 'WhatsApp', 'Alamat', 'Status']);
        User::where('role', 'user')->each(fn ($user) => $this->row([$user->name, $user->email, $user->phone, $user->address, $user->status]));
    }

    private function reviews(): void
    {
        $this->row(['User', 'Destinasi', 'Rating', 'Komentar', 'Status']);
        Review::with(['user', 'destination'])->each(fn ($review) => $this->row([$review->user?->name, $review->destination?->name, $review->rating, $review->comment, $review->status]));
    }

    private function messages(): void
    {
        $this->row(['Nama', 'Email', 'WhatsApp', 'Subjek', 'Pesan', 'Status']);
        ContactMessage::each(fn ($message) => $this->row([$message->name, $message->email, $message->phone, $message->subject, $message->message, $message->status]));
    }
}
