<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\Contact;
use App\Models\Feature;
use App\Models\Facility;
use App\Models\Tip;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'galleries' => Gallery::count(),
            'testimonials' => Testimonial::count(),
            'contacts' => Contact::count(),
            'contacts_unread' => Contact::where('is_read', false)->count(),
            'features' => Feature::count(),
            'facilities' => Facility::count(),
            'tips' => Tip::count(),
        ];

        $recentContacts = Contact::latest()->limit(5)->get();

        return view('admin.dashboard.index', compact('stats', 'recentContacts'));
    }
}
