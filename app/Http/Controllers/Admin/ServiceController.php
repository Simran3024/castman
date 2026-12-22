<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;

class ServiceController extends ResourceController
{
    protected function model(): string { return Service::class; }
    protected function route(): string { return 'services'; }
    protected function label(): string { return 'Service'; }

    protected function orderBy(): array { return ['sort_order', 'asc']; }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'sort_order', 'label' => 'Order'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
            ['key' => 'slug', 'label' => 'Slug (URL)', 'type' => 'text', 'rules' => 'nullable|string|max:255|regex:/^[a-z0-9-]+$/', 'help' => 'Leave blank to generate from the title.'],
            ['key' => 'icon', 'label' => 'Icon class', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'help' => 'Template icon class, e.g. flaticon-049-wiring (optional).'],
            ['key' => 'image', 'label' => 'Image', 'type' => 'image', 'rules' => 'required'],
            ['key' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rules' => 'nullable|string|max:500'],
            ['key' => 'content', 'label' => 'Content', 'type' => 'editor', 'rules' => 'nullable|string'],
            ['key' => 'meta_tags', 'label' => 'Meta tags / description', 'type' => 'textarea', 'rules' => 'nullable|string'],
            ['key' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
            ['key' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
