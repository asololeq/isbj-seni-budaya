<?php

namespace App\Http\Controllers;

use App\Models\{Announcement, Artwork, Exhibition, Facility, News, StudyProgram};
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $featuredArtworks = Artwork::where('status', 'published')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(3)
            ->get();

        return view('public.home', [
            'heroArtwork' => $featuredArtworks->first(),
            'featuredArtworks' => $featuredArtworks,
            'exhibitions' => Exhibition::where('status', 'published')
                ->orderByDesc('start_date')
                ->take(4)
                ->get(),
            'news' => News::with('user')
                ->where('status', 'published')
                ->orderByDesc('published_at')
                ->latest()
                ->take(3)
                ->get(),
            'announcements' => Announcement::where('status', 'published')
                ->orderByDesc('published_at')
                ->latest()
                ->take(3)
                ->get(),
            'studyPrograms' => StudyProgram::where('status', 'published')
                ->orderBy('name')
                ->take(4)
                ->get(),
            'facilities' => Facility::where('status', 'published')
                ->orderBy('name')
                ->take(4)
                ->get(),
        ]);
    }

    public function profile()
    {
        return view('public.profile', [
            'studyProgramsCount' => StudyProgram::where('status', 'published')->count(),
            'facilitiesCount' => Facility::where('status', 'published')->count(),
            'artworksCount' => Artwork::where('status', 'published')->count(),
        ]);
    }

    public function studyPrograms()
    {
        $programs = StudyProgram::where('status', 'published')
            ->orderBy('name')
            ->paginate(9);

        return view('public.study-programs.index', compact('programs'));
    }

    public function studyProgramDetail(string $slug)
    {
        $program = StudyProgram::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $otherPrograms = StudyProgram::where('status', 'published')
            ->whereKeyNot($program->id)
            ->orderBy('name')
            ->take(5)
            ->get();

        return view('public.study-programs.show', compact('program', 'otherPrograms'));
    }

    public function facilities()
    {
        $facilities = Facility::where('status', 'published')
            ->orderBy('name')
            ->paginate(9);

        return view('public.facilities.index', compact('facilities'));
    }

    public function news(Request $request)
    {
        $news = News::with('user')
            ->where('status', 'published')
            ->when($request->search, function ($q) use ($request) {
                $term = '%' . mb_strtolower($request->search) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(excerpt) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(content) LIKE ?', [$term]);
                });
            })
            ->orderByDesc('published_at')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.news.index', compact('news'));
    }

    public function newsDetail(string $slug)
    {
        $news = News::with('user')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedNews = News::where('status', 'published')
            ->whereKeyNot($news->id)
            ->orderByDesc('published_at')
            ->latest()
            ->take(3)
            ->get();

        return view('public.news.show', compact('news', 'relatedNews'));
    }

    public function announcements(Request $request)
    {
        $announcements = Announcement::with('user')
            ->where('status', 'published')
            ->when($request->search, function ($q) use ($request) {
                $term = '%' . mb_strtolower($request->search) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(content) LIKE ?', [$term]);
                });
            })
            ->orderByDesc('published_at')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.announcements.index', compact('announcements'));
    }

    public function announcementDetail(string $slug)
    {
        $announcement = Announcement::with('user')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $recentAnnouncements = Announcement::where('status', 'published')
            ->whereKeyNot($announcement->id)
            ->orderByDesc('published_at')
            ->latest()
            ->take(3)
            ->get();

        return view('public.announcements.show', compact('announcement', 'recentAnnouncements'));
    }

    public function artworks(Request $request)
    {
        $categories = Artwork::where('status', 'published')
            ->whereNotNull('category')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $mediums = Artwork::where('status', 'published')
            ->whereNotNull('medium')
            ->where('medium', '!=', '')
            ->select('medium')
            ->distinct()
            ->orderBy('medium')
            ->pluck('medium');

        $artworks = Artwork::with('user')
            ->where('status', 'published')
            ->when($request->search, function ($q) use ($request) {
                $term = '%' . mb_strtolower($request->search) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(artist_name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(description) LIKE ?', [$term]);
                });
            })
            ->when($request->category, fn ($q) => $q->where('category', $request->category))
            ->when($request->medium, fn ($q) => $q->where('medium', $request->medium))
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.artworks.index', compact('artworks', 'categories', 'mediums'));
    }

    public function artworkDetail(string $slug)
    {
        $artwork = Artwork::with('user')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedArtworks = Artwork::where('status', 'published')
            ->whereKeyNot($artwork->id)
            ->where('category', $artwork->category)
            ->latest()
            ->take(3)
            ->get();

        if ($relatedArtworks->count() < 3) {
            $excludeIds = $relatedArtworks->pluck('id')->push($artwork->id)->all();
            $fallback = Artwork::where('status', 'published')
                ->whereNotIn('id', $excludeIds)
                ->latest()
                ->take(3 - $relatedArtworks->count())
                ->get();
            $relatedArtworks = $relatedArtworks->concat($fallback);
        }

        return view('public.artworks.show', compact('artwork', 'relatedArtworks'));
    }

    public function exhibitions(Request $request)
    {
        $today = now()->toDateString();
        $activeFilter = in_array($request->waktu, ['ongoing', 'upcoming', 'completed'], true)
            ? $request->waktu
            : 'all';

        $exhibitions = Exhibition::with('user')
            ->where('status', 'published')
            ->when($request->search, function ($q) use ($request) {
                $term = '%' . mb_strtolower($request->search) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(location) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(description) LIKE ?', [$term]);
                });
            })
            ->when($activeFilter === 'upcoming', fn ($q) => $q->where('start_date', '>', $today))
            ->when($activeFilter === 'ongoing', fn ($q) => $q->where('start_date', '<=', $today)->where('end_date', '>=', $today))
            ->when($activeFilter === 'completed', fn ($q) => $q->where('end_date', '<', $today))
            ->orderByDesc('start_date')
            ->paginate(9)
            ->withQueryString();

        return view('public.exhibitions.index', compact('exhibitions', 'activeFilter'));
    }

    public function exhibitionDetail(string $slug)
    {
        $exhibition = Exhibition::with('user')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $otherExhibitions = Exhibition::where('status', 'published')
            ->whereKeyNot($exhibition->id)
            ->orderByDesc('start_date')
            ->take(3)
            ->get();

        return view('public.exhibitions.show', compact('exhibition', 'otherExhibitions'));
    }

    public function contact()
    {
        return view('public.contact');
    }
}
