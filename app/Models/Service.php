<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasImage;

    protected $fillable = ['title', 'slug', 'icon', 'image', 'short_description', 'content', 'meta_tags', 'sort_order', 'status'];

    protected $casts = ['status' => 'boolean'];
}
