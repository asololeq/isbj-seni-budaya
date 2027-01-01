<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArtworkRequest;
use App\Models\Artwork;
use Illuminate\Http\Request;

class ArtworkController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Artwork::class);

        $categories = Artwork::query()->select('category')->distinct()->orderBy('category')->pluck('category');

        $artworks = Artwork::with('user')
            ->when($request->search, function ($q) use ($request) {
                $term = "%{$request->search}%";
                $q->where(function ($sub) use ($term) {
                    $sub->whereILike('title', $term)
                        ->orWhereLike('artist_name', $term);
                });
            })
            ->when($request->category, fn ($q) => $q->where('category', $request->category))
            ->when($request->medium, fn ($q) => $q->whereILike('medium', "%{$request->medium}%"))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.artworks.index', compact('artworks', 'categories'));
    }

    public function create()
    {
        $this->authorize('create', Artwork::class);
        return view('admin.artworks.create');
    }

    public function store(ArtworkRequest $request)
    {
        $this->authorize('create', Artwork::class);
        $data = $request->validated();
        $disk = config('filesystems.uploads_disk', 'public');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('artworks', $disk);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['user_id'] = auth()->id();
        Artwork::create($data);

        return redirect()->route('admin.artworks.index')->with('success', 'Karya berhasil ditambahkan.');
    }

    public function edit(Artwork $artwork)
    {
        $this->authorize('update', $artwork);
        return view('admin.artworks.edit', compact('artwork'));
    }

    public function update(ArtworkRequest $request, Artwork $artwork)
    {
        $this->authorize('update', $artwork);
        $data = $request->validated();
        $disk = config('filesystems.uploads_disk', 'public');

        if ($request->hasFile('image')) {
            Artwork::deleteStoredFile($artwork->image);
            $data['image'] = $request->file('image')->store('artworks', $disk);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $artwork->update($data);

        return redirect()->route('admin.artworks.index')->with('success', 'Karya berhasil diperbarui.');
    }

    public function destroy(Artwork $artwork)
    {
        $this->authorize('delete', $artwork);
        Artwork::deleteStoredFile($artwork->image);
        $artwork->delete();

        return redirect()->route('admin.artworks.index')->with('success', 'Karya dihapus.');
    }
}
