<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminGalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('destination')->latest()->paginate(12);
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        $destinations = Destination::orderBy('name')->get();
        return view('admin.galleries.form', ['gallery' => new Gallery(), 'destinations' => $destinations, 'title' => 'Tambah Galeri']);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = $request->file('image')->store('galleries', 'public');
        Gallery::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        $destinations = Destination::orderBy('name')->get();
        return view('admin.galleries.form', compact('gallery', 'destinations') + ['title' => 'Edit Galeri']);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $this->validated($request, false);
        if ($request->hasFile('image')) {
            if ($gallery->image && ! Str::startsWith($gallery->image, 'assets/')) {
                Storage::disk('public')->delete($gallery->image);
            }
            $data['image'] = $request->file('image')->store('galleries', 'public');
        }
        $gallery->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image && ! Str::startsWith($gallery->image, 'assets/')) {
            Storage::disk('public')->delete($gallery->image);
        }
        $gallery->delete();
        return back()->with('success', 'Galeri berhasil dihapus.');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'title' => ['required', 'string', 'max:160'],
            'caption' => ['nullable', 'string', 'max:255'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
