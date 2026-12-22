<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasImage;

    protected $fillable = ['title', 'slug', 'category', 'image', 'content', 'sort_order', 'status'];

    protected $casts = ['status' => 'boolean'];
}
