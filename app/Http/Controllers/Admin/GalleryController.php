<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gallery;

class GalleryController extends ResourceController
{
    protected function model(): string { return Gallery::class; }
    protected function route(): string { return 'galleries'; }
    protected function label(): string { return 'Gallery item'; }

    protected function orderBy(): array { return ['sort_order', 'asc']; }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'category', 'label' => 'Category'],
            ['key' => 'sort_order', 'label' => 'Order'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
            ['key' => 'slug', 'label' => 'Slug (URL)', 'type' => 'text', 'rules' => 'nullable|string|max:255|regex:/^[a-z0-9-]+$/', 'help' => 'Leave blank to generate from the title.'],
            ['key' => 'category', 'label' => 'Category label', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
            ['key' => 'image', 'label' => 'Image', 'type' => 'image', 'rules' => 'required'],
            ['key' => 'content', 'label' => 'Details (project page)', 'type' => 'editor', 'rules' => 'nullable|string'],
            ['key' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
            ['key' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
