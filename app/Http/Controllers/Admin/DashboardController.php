<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Banner, Blog, Enquiry, Gallery, Product, Service, Testimonial};

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'stats' => [
                ['Enquiries', Enquiry::count(), 'admin.enquiries.index', 'bi-envelope'],
                ['Products', Product::count(), 'admin.products.index', 'bi-box-seam'],
                ['Services', Service::count(), 'admin.services.index', 'bi-gear'],
                ['Blogs', Blog::count(), 'admin.blogs.index', 'bi-journal-text'],
                ['Gallery', Gallery::count(), 'admin.galleries.index', 'bi-images'],
                ['Testimonials', Testimonial::count(), 'admin.testimonials.index', 'bi-chat-quote'],
                ['Banners', Banner::count(), 'admin.banners.index', 'bi-image'],
            ],
            'unread' => Enquiry::where('is_read', false)->count(),
            'latest' => Enquiry::latest()->take(5)->get(),
        ]);
    }
}
