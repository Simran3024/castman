<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;

class TestimonialController extends ResourceController
{
    protected function model(): string { return Testimonial::class; }
    protected function route(): string { return 'testimonials'; }
    protected function label(): string { return 'Testimonial'; }

    protected function orderBy(): array { return ['sort_order', 'asc']; }
    protected function slugSource(): string { return 'name'; }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Photo', 'type' => 'image'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'designation', 'label' => 'Designation'],
            ['key' => 'rating', 'label' => 'Rating'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:150'],
            ['key' => 'designation', 'label' => 'Designation', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
            ['key' => 'reason', 'label' => 'Heading', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'default' => 'Great Service'],
            ['key' => 'message', 'label' => 'Message', 'type' => 'textarea', 'rules' => 'required|string'],
            ['key' => 'image', 'label' => 'Photo', 'type' => 'image', 'rules' => 'nullable'],
            ['key' => 'rating', 'label' => 'Rating (1-5)', 'type' => 'number', 'rules' => 'required|integer|min:1|max:5', 'default' => 5],
            ['key' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
            ['key' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
