<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', News::class);

        $news = News::with('user')
            ->when($request->search, fn ($q) => $q->whereILike('title', "%{$request->search}%"))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $this->authorize('create', News::class);
        return view('admin.news.create');
    }

    public function store(NewsRequest $request)
    {
        $this->authorize('create', News::class);
        $data = $request->validated();
        $disk = config('filesystems.uploads_disk', 'public');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', $disk);
        }

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $data['user_id'] = auth()->id();
        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit(News $news)
    {
        $this->authorize('update', $news);
        return view('admin.news.edit', compact('news'));
    }

    public function update(NewsRequest $request, News $news)
    {
        $this->authorize('update', $news);
        $data = $request->validated();
        $disk = config('filesystems.uploads_disk', 'public');

        if ($request->hasFile('image')) {
            News::deleteStoredFile($news->image);
            $data['image'] = $request->file('image')->store('news', $disk);
        }

        if ($data['status'] === 'published' && empty($data['published_at']) && !$news->published_at) {
            $data['published_at'] = now();
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        $this->authorize('delete', $news);
        News::deleteStoredFile($news->image);
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita dihapus.');
    }
}
