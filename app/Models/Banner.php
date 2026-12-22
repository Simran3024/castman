<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasImage;

    protected $fillable = ['title', 'subtitle', 'watermark', 'image', 'button_text', 'button_link', 'sort_order', 'status'];

    protected $casts = ['status' => 'boolean'];
}
