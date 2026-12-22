<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasImage;

    protected $fillable = ['title', 'slug', 'author', 'category', 'image', 'content', 'meta_tags', 'published_at', 'status'];

    protected $casts = ['status' => 'boolean', 'published_at' => 'date'];
}
