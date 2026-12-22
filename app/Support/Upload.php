<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class Upload
{
    /** Move an uploaded file into public/<dir> and return its public-relative path. */
    public static function store(UploadedFile $file, string $dir): string
    {
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path($dir), $name);

        return $dir . '/' . $name;
    }

    public static function delete(?string $path): void
    {
        if ($path && is_file(public_path($path)) && str_starts_with($path, 'uploads/')) {
            @unlink(public_path($path));
        }
    }
}
