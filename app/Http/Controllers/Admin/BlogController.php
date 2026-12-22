<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;

class BlogController extends ResourceController
{
    protected function model(): string { return Blog::class; }
    protected function route(): string { return 'blogs'; }
    protected function label(): string { return 'Blog'; }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'category', 'label' => 'Category'],
            ['key' => 'author', 'label' => 'Author'],
            ['key' => 'published_at', 'label' => 'Date', 'type' => 'date'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
            ['key' => 'slug', 'label' => 'Slug (URL)', 'type' => 'text', 'rules' => 'nullable|string|max:255|regex:/^[a-z0-9-]+$/', 'help' => 'Leave blank to generate from the title.'],
            ['key' => 'category', 'label' => 'Category / Tag', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
            ['key' => 'author', 'label' => 'Author', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'default' => 'admin'],
            ['key' => 'published_at', 'label' => 'Published date', 'type' => 'date', 'rules' => 'nullable|date'],
            ['key' => 'image', 'label' => 'Image', 'type' => 'image', 'rules' => 'required'],
            ['key' => 'content', 'label' => 'Content', 'type' => 'editor', 'rules' => 'nullable|string'],
            ['key' => 'meta_tags', 'label' => 'Meta tags / description', 'type' => 'textarea', 'rules' => 'nullable|string'],
            ['key' => 'status', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
