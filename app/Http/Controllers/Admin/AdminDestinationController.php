<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminDestinationController extends Controller
{
    public function index(Request $request)
    {
        $destinations = Destination::with('category')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->search.'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->orderBy('name')->get();
        return view('admin.destinations.form', ['destination' => new Destination(), 'categories' => $categories, 'title' => 'Tambah Destinasi']);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('destinations', 'public');
        }

        Destination::create($data);

        return redirect()->route('admin.destinasi.index')->with('success', 'Destinasi berhasil ditambahkan.');
    }

    public function edit(Destination $destination)
    {
        $categories = Category::where('status', 'active')->orderBy('name')->get();
        return view('admin.destinations.form', compact('destination', 'categories') + ['title' => 'Edit Destinasi']);
    }

    public function update(Request $request, Destination $destination)
    {
        $data = $this->validated($request, $destination->id);
        $data['slug'] = $this->uniqueSlug($data['name'], $destination->id);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('main_image')) {
            if ($destination->main_image && ! Str::startsWith($destination->main_image, 'assets/')) {
                Storage::disk('public')->delete($destination->main_image);
            }
            $data['main_image'] = $request->file('main_image')->store('destinations', 'public');
        }

        $destination->update($data);

        return redirect()->route('admin.destinasi.index')->with('success', 'Destinasi berhasil diperbarui.');
    }

    public function destroy(Destination $destination)
    {
        if ($destination->main_image && ! Str::startsWith($destination->main_image, 'assets/')) {
            Storage::disk('public')->delete($destination->main_image);
        }
        $destination->delete();
        return back()->with('success', 'Destinasi berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:120'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'status' => ['required', 'in:active,inactive,draft'],
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (Destination::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
