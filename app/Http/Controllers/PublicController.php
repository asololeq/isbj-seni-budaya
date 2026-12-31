<?php

namespace App\Http\Controllers;

use App\Models\{News, Announcement, StudyProgram, Facility, Artwork, Exhibition};
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'news' => News::where('status', 'published')->latest()->take(3)->get(),
            'announcements' => Announcement::where('status', 'published')->latest()->take(3)->get(),
            'featuredArtworks' => Artwork::where('status', 'published')->latest()->take(3)->get(),
            'exhibitions' => Exhibition::where('status', 'published')->latest()->take(3)->get(),
            'studyPrograms' => StudyProgram::where('status', 'published')->take(3)->get(),
            'facilities' => Facility::where('status', 'published')->take(3)->get(),
        ]);
    }

    public function profile()
    {
        return view('public.profile');
    }

    public function news()
    {
        $news = News::where('status', 'published')->latest()->paginate(9);
        return view('public.news.index', compact('news'));
    }

    public function newsDetail($slug)
    {
        $news = News::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('public.news.show', compact('news'));
    }

    public function announcements()
    {
        $announcements = Announcement::where('status', 'published')->latest()->paginate(9);
        return view('public.announcements.index', compact('announcements'));
    }

    public function announcementDetail($slug)
    {
        $announcement = Announcement::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('public.announcements.show', compact('announcement'));
    }

    public function studyPrograms()
    {
        $programs = StudyProgram::where('status', 'published')->get();
        return view('public.study-programs.index', compact('programs'));
    }

    public function studyProgramDetail($slug)
    {
        $program = StudyProgram::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('public.study-programs.show', compact('program'));
    }

    public function facilities()
    {
        $facilities = Facility::where('status', 'published')->get();
        return view('public.facilities.index', compact('facilities'));
    }

    public function artworks()
    {
        $artworks = Artwork::where('status', 'published')->latest()->paginate(12);
        return view('public.artworks.index', compact('artworks'));
    }

    public function artworkDetail($slug)
    {
        $artwork = Artwork::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('public.artworks.show', compact('artwork'));
    }

    public function exhibitions()
    {
        $exhibitions = Exhibition::where('status', 'published')->latest()->paginate(9);
        return view('public.exhibitions.index', compact('exhibitions'));
    }

    public function exhibitionDetail($slug)
    {
        $exhibition = Exhibition::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('public.exhibitions.show', compact('exhibition'));
    }

    public function contact()
    {
        return view('public.contact');
    }
}
