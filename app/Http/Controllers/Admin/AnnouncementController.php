<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Http\Requests\AnnouncementRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Announcement::class);
        $announcements = Announcement::when($request->search, fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        $this->authorize('create', Announcement::class);
        return view('admin.announcements.create');
    }

    public function store(AnnouncementRequest $request)
    {
        $this->authorize('create', Announcement::class);
        $data = $request->validated();
        if ($request->hasFile('file_attachment')) {
            $data['file_attachment'] = $request->file('file_attachment')->store('announcements', 'public');
        }
        $data['user_id'] = auth()->id();
        Announcement::create($data);
        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman dibuat.');
    }

    public function edit(Announcement $announcement)
    {
        $this->authorize('update', $announcement);
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(AnnouncementRequest $request, Announcement $announcement)
    {
        $this->authorize('update', $announcement);
        $data = $request->validated();
        if ($request->hasFile('file_attachment')) {
            if ($announcement->file_attachment) Storage::disk('public')->delete($announcement->file_attachment);
            $data['file_attachment'] = $request->file('file_attachment')->store('announcements', 'public');
        }
        $announcement->update($data);
        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->authorize('delete', $announcement);
        if ($announcement->file_attachment) Storage::disk('public')->delete($announcement->file_attachment);
        $announcement->delete();
        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman dihapus.');
    }
}
