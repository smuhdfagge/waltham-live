<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home');
    }

    public function about()
    {
        return view('site.about');
    }

    public function whatWeDo()
    {
        return view('site.what-we-do');
    }

    public function visionMission()
    {
        return view('site.vision-mission');
    }

    public function services()
    {
        return view('site.services');
    }

    public function directors()
    {
        return view('site.directors');
    }

    public function management()
    {
        return view('site.management');
    }

    public function proposal()
    {
        return view('site.proposal');
    }

    public function contact()
    {
        return view('site.contact');
    }
}
