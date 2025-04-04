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
            $disk = Storage::disk('public');
        
            if (!$disk->exists($folder)) {
                $disk->makeDirectory($folder);
            }
    
            $extension = $file->extension();
            $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
    
            if (!in_array($extension, $allowedExtensions)) {
                throw new \Exception("Format file tidak didukung.");
            }
    
            $filename = sprintf(
                "%s_%s_%s.%s",
                $prefix,
                session()->get('periode'),
                rand(),
                $extension
            );
    
            return $file->storeAs($folder, $filename, 'public');
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Hapus file dari storage.
     *
     * @param string $filePath
     * @return bool
     */
    private function hapusFile($filePath)
    {
        try {
            return Storage::disk('public')->delete($filePath);
        } catch (\Exception $e) {
            throw $e;
        }
    }
}
