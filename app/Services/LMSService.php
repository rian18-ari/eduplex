<?php

namespace App\Services;

use App\Models\Material;
use App\Models\Assignment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class LMSService
{
    /**
     * Upload material and save record.
     */
    public function uploadMaterial(array $data, UploadedFile $file)
    {
        $path = $file->store('materials', 'public');
        
        return Material::create(array_merge($data, [
            'file_path' => $path
        ]));
    }

    /**
     * Create assignment with optional file.
     */
    public function createAssignment(array $data, ?UploadedFile $file = null)
    {
        $path = $file ? $file->store('assignments', 'public') : null;

        return Assignment::create(array_merge($data, [
            'file_path' => $path
        ]));
    }
}
