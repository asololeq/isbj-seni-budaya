<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Facility::class);

        $facilities = Facility::query()
            ->when($request->search, fn ($q) => $q->whereILike('name', "%{$request->search}%"))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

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
        $disk = config('filesystems.uploads_disk', 'public');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('facilities', $disk);
        }

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dibuat.');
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
        $disk = config('filesystems.uploads_disk', 'public');

        if ($request->hasFile('image')) {
            Facility::deleteStoredFile($facility->image);
            $data['image'] = $request->file('image')->store('facilities', $disk);
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        $this->authorize('delete', $facility);
        Facility::deleteStoredFile($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas dihapus.');
    }
}
