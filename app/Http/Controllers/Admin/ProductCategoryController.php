<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProductCategory;

class ProductCategoryController extends ResourceController
{
    protected function model(): string { return ProductCategory::class; }
    protected function route(): string { return 'productCategories'; }
    protected function label(): string { return 'Product category'; }

    protected function orderBy(): array { return ['sort_order', 'asc']; }
    protected function slugSource(): string { return 'name'; }
    protected function uploadDir(): string { return 'uploads/product-categories'; }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'slug', 'label' => 'Slug'],
            ['key' => 'sort_order', 'label' => 'Order'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:150'],
            ['key' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:150|regex:/^[a-z0-9-]+$/', 'help' => 'Used for the shop filter. Leave blank to generate.'],
            ['key' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
        ];
    }
}
