<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Http\Requests\FacilityRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Facility::class);
        $facilities = Facility::when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->paginate(10);
        return view('admin.facilities.index', compact('facilities'));
    }

    public function create()
    {
        $this->authorize('create', Facility::class);
        return view('admin.facilities.create');
    }

    public function store(FacilityRequest $request)
    {
        $this->authorize('create', Facility::class);
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('facilities', 'public');
        }
        Facility::create($data);
        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas dibuat.');
    }

    public function edit(Facility $facility)
    {
        $this->authorize('update', $facility);
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility)
    {
        $this->authorize('update', $facility);
        $data = $request->validated();
        if ($request->hasFile('image')) {
            if ($facility->image) Storage::disk('public')->delete($facility->image);
            $data['image'] = $request->file('image')->store('facilities', 'public');
        }
        $facility->update($data);
        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        $this->authorize('delete', $facility);
        if ($facility->image) Storage::disk('public')->delete($facility->image);
        $facility->delete();
        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas dihapus.');
    }
}
