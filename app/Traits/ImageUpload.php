<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait ImageUpload
{
    public function uploadLocal(UploadedFile $uploadedFile, $folder = null, $disk = 'public', $filename = null)
    {
        $name = !is_null($filename) ? $filename : Str::random(25);
        $ext = strtolower($uploadedFile->getClientOriginalExtension());
        $imageName = $name.'.'.$ext;
        $file = $uploadedFile->storeAs($folder, $imageName, $disk);

        return $imageName;
    }
}