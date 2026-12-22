<?php

namespace App\Models\Concerns;

trait HasImage
{
    /** Public URL of the uploaded image (or null when none). */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset($this->image) : null;
    }
}
