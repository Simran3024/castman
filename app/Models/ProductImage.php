<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasImage;

    protected $fillable = ['product_id', 'image'];
}
