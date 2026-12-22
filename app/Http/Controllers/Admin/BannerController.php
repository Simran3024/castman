<?php

namespace App\Http\Controllers\Admin;

use App\Models\Banner;

class BannerController extends ResourceController
{
    protected function model(): string { return Banner::class; }
    protected function route(): string { return 'banners'; }
    protected function label(): string { return 'Banner'; }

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
            ['key' => 'subtitle', 'label' => 'Small heading', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
            ['key' => 'title', 'label' => 'Title', 'type' => 'textarea', 'rules' => 'required|string|max:255', 'help' => 'Use a line break (Enter) to split the title in two lines.'],
            ['key' => 'watermark', 'label' => 'Big outlined word', 'type' => 'text', 'rules' => 'nullable|string|max:60'],
            ['key' => 'image', 'label' => 'Background image', 'type' => 'image', 'rules' => 'required'],
            ['key' => 'button_text', 'label' => 'Button text', 'type' => 'text', 'rules' => 'nullable|string|max:60'],
            ['key' => 'button_link', 'label' => 'Button link', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            ['key' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
            ['key' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
