<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExhibitionRequest;
use App\Models\Exhibition;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Exhibition::class);

        $exhibitions = Exhibition::with('user')
            ->when($request->search, function ($q) use ($request) {
                $term = "%{$request->search}%";
                $q->where(function ($sub) use ($term) {
                    $sub->whereILike('title', $term)
                        ->orWhereLike('location', $term);
                });
            })
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.exhibitions.index', compact('exhibitions'));
    }

    public function create()
    {
        $this->authorize('create', Exhibition::class);
        return view('admin.exhibitions.create');
    }

    public function store(ExhibitionRequest $request)
    {
        $this->authorize('create', Exhibition::class);
        $data = $request->validated();
        $disk = config('filesystems.uploads_disk', 'public');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('exhibitions', $disk);
        }

        $data['user_id'] = auth()->id();
        Exhibition::create($data);

        return redirect()->route('admin.exhibitions.index')->with('success', 'Agenda pameran berhasil dibuat.');
    }

    public function edit(Exhibition $exhibition)
    {
        $this->authorize('update', $exhibition);
        return view('admin.exhibitions.edit', compact('exhibition'));
    }

    public function update(ExhibitionRequest $request, Exhibition $exhibition)
    {
        $this->authorize('update', $exhibition);
        $data = $request->validated();
        $disk = config('filesystems.uploads_disk', 'public');

        if ($request->hasFile('image')) {
            Exhibition::deleteStoredFile($exhibition->image);
            $data['image'] = $request->file('image')->store('exhibitions', $disk);
        }

        $exhibition->update($data);

        return redirect()->route('admin.exhibitions.index')->with('success', 'Agenda pameran berhasil diperbarui.');
    }

    public function destroy(Exhibition $exhibition)
    {
        $this->authorize('delete', $exhibition);
        Exhibition::deleteStoredFile($exhibition->image);
        $exhibition->delete();

        return redirect()->route('admin.exhibitions.index')->with('success', 'Agenda pameran dihapus.');
    }
}
