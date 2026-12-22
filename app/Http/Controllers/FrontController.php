<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Service;

/** Public detail pages whose content comes from the admin panel. */
class FrontController extends Controller
{
    public function blog(string $slug)
    {
        $post = Blog::where('status', true)->where('slug', $slug)->firstOrFail();
        $prev = Blog::where('status', true)->where('id', '<', $post->id)->orderByDesc('id')->first();
        $next = Blog::where('status', true)->where('id', '>', $post->id)->orderBy('id')->first();

        return view('pages.news-show', compact('post', 'prev', 'next'));
    }

    public function service(string $slug)
    {
        $service = Service::where('status', true)->where('slug', $slug)->firstOrFail();
        $services = Service::where('status', true)->orderBy('sort_order')->get();

        return view('pages.service-show', compact('service', 'services'));
    }

    public function product(string $slug)
    {
        $product = Product::with('images', 'category')->where('status', true)->where('slug', $slug)->firstOrFail();

        return view('pages.product-show', compact('product'));
    }

    public function project(string $slug)
    {
        $project = Gallery::where('status', true)->where('slug', $slug)->firstOrFail();

        return view('pages.project-show', compact('project'));
    }
}
