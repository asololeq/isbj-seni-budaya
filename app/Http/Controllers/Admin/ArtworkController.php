<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artwork;
use App\Http\Requests\ArtworkRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtworkController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Artwork::class);
        $artworks = Artwork::when($request->search, fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->paginate(10);
        return view('admin.artworks.index', compact('artworks'));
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
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('artworks', 'public');
        }
        $data['user_id'] = auth()->id();
        Artwork::create($data);
        return redirect()->route('admin.artworks.index')->with('success', 'Karya dibuat.');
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
        if ($request->hasFile('image')) {
            if ($artwork->image) Storage::disk('public')->delete($artwork->image);
            $data['image'] = $request->file('image')->store('artworks', 'public');
        }
        $artwork->update($data);
        return redirect()->route('admin.artworks.index')->with('success', 'Karya diperbarui.');
    }

    public function destroy(Artwork $artwork)
    {
        $this->authorize('delete', $artwork);
        if ($artwork->image) Storage::disk('public')->delete($artwork->image);
        $artwork->delete();
        return redirect()->route('admin.artworks.index')->with('success', 'Karya dihapus.');
    }
}
