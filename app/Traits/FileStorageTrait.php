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
            Settings::setPdfRendererName(Settings::PDF_RENDERER_DOMPDF);
            Settings::setPdfRendererPath(base_path('vendor/dompdf/dompdf'));

            if (!Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->makeDirectory($folder);
            }

            $filename = $prefix . '_' . time() . '_' . rand();

            if ($file->extension() !== 'pdf') {
                $phpWord = IOFactory::load($file->getRealPath());

                $tempPdfPath = tempnam(sys_get_temp_dir(), 'docx_to_pdf_') . '.pdf';
                $phpWord->save($tempPdfPath, 'PDF');

                $file = new UploadedFile(
                    $tempPdfPath,
                    $filename . '.pdf',
                    'application/pdf',
                    null,
                    true
                );

                $filename .= '.pdf';
            } else {
                $filename .= '.' . $file->extension();
            }

            $path = $file->storeAs($folder, $filename, 'public');
            \Log::info("File saved at: " . $path);

            return $path;
        } catch (\Exception $e) {
            \Log::error("Error uploading file: " . $e->getMessage());
            throw $e;
        }
    }
}