<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home');
    }

    public function profile()
    {
        return view('public.profile');
    }

    public function studyPrograms()
    {
        return view('public.study-programs.index');
    }

    public function studyProgramDetail($slug)
    {
        return view('public.study-programs.show');
    }

    public function facilities()
    {
        return view('public.facilities.index');
    }

    public function news()
    {
        return view('public.news.index');
    }

    public function newsDetail($slug)
    {
        return view('public.news.show');
    }

    public function announcements()
    {
        return view('public.announcements.index');
    }

    public function announcementDetail($slug)
    {
        return view('public.announcements.show');
    }

    public function artworks()
    {
        return view('public.artworks.index');
    }

    public function artworkDetail($slug)
    {
        return view('public.artworks.show');
    }

    public function exhibitions()
    {
        return view('public.exhibitions.index');
    }

    public function exhibitionDetail($slug)
    {
        return view('public.exhibitions.show');
    }

    public function contact()
    {
        return view('public.contact');
    }
}
