<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Announcement, Artwork, Exhibition, Facility, News, StudyProgram, User};

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'news' => News::count(),
                'news_published' => News::where('status', 'published')->count(),
                'announcements' => Announcement::count(),
                'announcements_published' => Announcement::where('status', 'published')->count(),
                'artworks' => Artwork::count(),
                'artworks_published' => Artwork::where('status', 'published')->count(),
                'exhibitions' => Exhibition::count(),
                'exhibitions_published' => Exhibition::where('status', 'published')->count(),
                'study_programs' => StudyProgram::count(),
                'facilities' => Facility::count(),
                'users' => User::count(),
            ],
            'latestNews' => News::with('user')->latest()->take(4)->get(),
            'latestArtworks' => Artwork::latest()->take(4)->get(),
        ]);
    }
}
