<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasImage;

    protected $fillable = ['category_id', 'title', 'slug', 'price', 'image', 'short_description', 'content', 'meta_tags', 'sort_order', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}
