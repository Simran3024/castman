<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasImage;

    protected $fillable = ['name', 'designation', 'reason', 'message', 'image', 'rating', 'sort_order', 'status'];

    protected $casts = ['status' => 'boolean'];
}
