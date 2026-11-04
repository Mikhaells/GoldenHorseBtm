<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\Setting;
use App\Models\Facility;
use App\Models\Tip;
use App\Models\HeroSection;

class PageController extends Controller
{
    public function home()
    {
        $hero = HeroSection::where('is_active', true)->first();
        $services = Service::where('is_active', true)->limit(3)->get();
        $galleries = Gallery::orderBy('sort_order')->limit(6)->get();
        $testimonials = Testimonial::where('is_active', true)->latest()->limit(5)->get();

        return view('pages.home', compact('hero', 'services', 'galleries', 'testimonials'));
    }

    public function about()
    {
        $facilities = Facility::where('is_active', true)->orderBy('sort_order')->get();
        $tips = Tip::where('is_active', true)->orderBy('sort_order')->get();

        return view('pages.about', compact('facilities', 'tips'));
    }
}
