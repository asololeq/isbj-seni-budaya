<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exhibition;
use App\Http\Requests\ExhibitionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExhibitionController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Exhibition::class);
        $exhibitions = Exhibition::when($request->search, fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->paginate(10);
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
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('exhibitions', 'public');
        }
        $data['user_id'] = auth()->id();
        Exhibition::create($data);
        return redirect()->route('admin.exhibitions.index')->with('success', 'Pameran dibuat.');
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
        if ($request->hasFile('image')) {
            if ($exhibition->image) Storage::disk('public')->delete($exhibition->image);
            $data['image'] = $request->file('image')->store('exhibitions', 'public');
        }
        $exhibition->update($data);
        return redirect()->route('admin.exhibitions.index')->with('success', 'Pameran diperbarui.');
    }

    public function destroy(Exhibition $exhibition)
    {
        $this->authorize('delete', $exhibition);
        if ($exhibition->image) Storage::disk('public')->delete($exhibition->image);
        $exhibition->delete();
        return redirect()->route('admin.exhibitions.index')->with('success', 'Pameran dihapus.');
    }
}
