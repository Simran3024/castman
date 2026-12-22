<?php

namespace App\Providers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    /**
     * Feed the existing frontend views with admin-managed content.
     * Each view still falls back to its original static markup when a table is empty,
     * so the site looks exactly as before until content is added.
     */
    public function boot(): void
    {
        $blogs = fn ($limit = null) => Blog::where('status', true)->orderByDesc('published_at')->orderByDesc('id')->when($limit, fn ($q) => $q->limit($limit))->get();
        $services = fn ($limit = null) => Service::where('status', true)->orderBy('sort_order')->orderBy('id')->when($limit, fn ($q) => $q->limit($limit))->get();
        $projects = fn ($limit = null) => Gallery::where('status', true)->orderBy('sort_order')->orderBy('id')->when($limit, fn ($q) => $q->limit($limit))->get();
        $testimonials = fn () => Testimonial::where('status', true)->orderBy('sort_order')->orderBy('id')->get();

        $dbDown = false;   // after one failed connection, don't wait on MySQL again in this request
        $safe = function (callable $fn) use (&$dbDown) {
            if ($dbDown) {
                return collect();
            }
            try {
                return $fn();
            } catch (\Throwable $e) {      // MySQL off, or tables not migrated yet
                $dbDown = (string) $e->getCode() === '2002';
                return collect();
            }
        };

        View::composer(['pages.news', 'partials.home*.news'], fn ($v) => $v->with('dbBlogs', $safe($blogs)));
        View::composer(['pages.services', 'partials.home*.service*'], fn ($v) => $v->with('dbServices', $safe($services)));
        View::composer(['pages.projects', 'partials.home*.project*'], fn ($v) => $v->with('dbProjects', $safe($projects)));
        View::composer(['pages.testimonials', 'partials.home*.testimonial*'], fn ($v) => $v->with('dbTestimonials', $safe($testimonials)));
        View::composer(['partials.home*.slider*'], fn ($v) => $v->with('dbBanners', $safe(fn () => Banner::where('status', true)->orderBy('sort_order')->orderBy('id')->get())));
        View::composer('pages.shop', fn ($v) => $v->with([
            'dbProducts' => $safe(fn () => Product::with('category')->where('status', true)->orderBy('sort_order')->orderBy('id')->get()),
            'dbCategories' => $safe(fn () => ProductCategory::orderBy('sort_order')->get()),
        ]));
    }
}
