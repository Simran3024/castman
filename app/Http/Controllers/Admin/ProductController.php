<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Support\Upload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ProductController extends ResourceController
{
    protected function model(): string { return Product::class; }
    protected function route(): string { return 'products'; }
    protected function label(): string { return 'Product'; }
    protected function orderBy(): array { return ['sort_order', 'asc']; }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'category.name', 'label' => 'Category'],
            ['key' => 'price', 'label' => 'Price'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
            ['key' => 'slug', 'label' => 'Slug (URL)', 'type' => 'text', 'rules' => 'nullable|string|max:255|regex:/^[a-z0-9-]+$/', 'help' => 'Leave blank to generate from the title.'],
            ['key' => 'category_id', 'label' => 'Category', 'type' => 'select', 'rules' => 'nullable|exists:product_categories,id', 'options' => ProductCategory::orderBy('sort_order')->pluck('name', 'id')->all()],
            ['key' => 'price', 'label' => 'Price', 'type' => 'text', 'rules' => 'nullable|string|max:50', 'help' => 'Shown as typed, e.g. $32.00 or Rs. 1,500'],
            ['key' => 'image', 'label' => 'Main image', 'type' => 'image', 'rules' => 'required'],
            ['key' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
            ['key' => 'content', 'label' => 'Description', 'type' => 'editor', 'rules' => 'nullable|string'],
            ['key' => 'meta_tags', 'label' => 'Meta tags / description', 'type' => 'textarea', 'rules' => 'nullable|string'],
            ['key' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
            ['key' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function extra(): array
    {
        return ['gallery' => true];
    }

    protected function validated(Request $request, ?Model $item = null): array
    {
        $request->validate([
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:10240',
        ]);

        return parent::validated($request, $item);
    }

    protected function saved(Model $item, Request $request): void
    {
        // delete ticked gallery images
        if ($request->filled('remove_images')) {
            foreach (ProductImage::where('product_id', $item->id)->whereIn('id', $request->remove_images)->get() as $img) {
                Upload::delete($img->image);
                $img->delete();
            }
        }
        // add new gallery images
        foreach ((array) $request->file('gallery_images', []) as $file) {
            $item->images()->create(['image' => Upload::store($file, 'uploads/products/gallery')]);
        }
    }

    protected function deleteFiles(Model $item): void
    {
        parent::deleteFiles($item);
        foreach ($item->images as $img) {
            Upload::delete($img->image);
        }
    }
}
