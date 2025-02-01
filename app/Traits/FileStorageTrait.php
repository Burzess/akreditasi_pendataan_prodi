<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;

trait FileStorageTrait
{
    /**
     * Simpan file ke folder yang ditentukan.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @param string $prefix
     * @return string
     */
    private function simpanFile($file, $folder, $prefix)
    {
        try {
            if (!Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->makeDirectory($folder);
            }

            $filename = $prefix . '_' . session()->get('periode') . '_' . rand();

            if ($file->extension() !== 'pdf') {
                $filename .= '.' . $file->extension();
            }

            $path = $file->storeAs($folder, $filename, 'public');
            return $path;
        } catch (\Exception $e) {
            throw $e;
        }
    }
}