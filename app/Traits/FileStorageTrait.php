<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Exception;

trait FileStorageTrait
{
    private string $token;

    public function __construct()
    {
        $this->token = env('MITE_DRIVE_TOKEN');
    }

    /**
     * Buat folder baru di server API.
     *
     * @param string $folderName
     * @return string Folder ID atau nama folder
     * @throws \Exception
     */
    private function buatFolder(string $folderName): string
    {
        try {
            // Konfigurasi API
            $createFolderUrl = "https://api.mitedrive.com/api/folders";

            // Kirim permintaan POST untuk membuat folder
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $createFolderUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['name' => $folderName]));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Eksekusi request
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // Cek respons dari API
            if ($httpCode !== 200 && $httpCode !== 201) {
                Log::error("API Create Folder Error: " . $response);
                throw new Exception("Gagal membuat folder di server.");
            }

            // Parsing respons JSON
            $responseData = json_decode($response, true);
            if (!isset($responseData['data']['id'])) {
                throw new Exception("Respons API tidak mengandung ID folder.");
            }

            // Kembalikan ID folder
            return $responseData['data']['id'];
        } catch (Exception $e) {
            Log::error("Error in buatFolder: " . $e->getMessage());
            throw $e;
        }
    }

    private function cekFolderExist(string $folderName): ?string
    {
        try {
            // Konfigurasi API untuk mendapatkan daftar folder
            $listFoldersUrl = "https://api.mitedrive.com/api/folders";

            // Kirim permintaan GET untuk mendapatkan daftar folder
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $listFoldersUrl);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Eksekusi request
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200) {
                Log::error("API List Folders Error: " . $response);
                throw new Exception("Gagal mendapatkan daftar folder.");
            }

            // Parsing respons JSON
            $responseData = json_decode($response, true);
            foreach ($responseData['data'] as $folder) {
                if ($folder['name'] === $folderName) {
                    return $folder['id'];
                }
            }

            return null;
        } catch (Exception $e) {
            Log::error("Error in cekFolderExist: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Simpan file ke server API.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folderName
     * @param string $prefix
     * @return string URL file yang diunggah
     * @throws \Exception
     */
    private function simpanFile(UploadedFile $file, string $folderName, string $prefix): string
    {
        try {
            // Validasi ekstensi file
            $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
            $extension = $file->extension();
            if (!in_array($extension, $allowedExtensions)) {
                throw new Exception("Format file tidak didukung.");
            }

            // Persiapkan nama file
            $filename = sprintf(
                "%s_%s_%s.%s",
                $prefix,
                session()->get('periode'),
                rand(),
                $extension
            );

            $folderId = $this->cekFolderExist($folderName);
            if ($folderId === null) {
                $folderId = $this->buatFolder($folderName);
            }

            // Konfigurasi API upload
            $uploadUrl = "https://api.mitedrive.com/api/upload";

            // Kirim file ke API
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $uploadUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $this->token,
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, [
                'file' => new \CURLFile($file->getPathname(), $file->getMimeType(), $filename),
                'folder_id' => $folderId,
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Eksekusi request
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200 && $httpCode !== 201) {
                Log::error("API Upload Error: " . $response);
                throw new Exception("Gagal mengunggah file.");
            }

            // Parsing respons JSON
            $responseData = json_decode($response, true);
            if (!isset($responseData['data']['original_url'])) {
                throw new Exception("Respons API tidak mengandung URL file.");
            }

            // Kembalikan URL file
            return $responseData['data']['original_url'];
        } catch (Exception $e) {
            Log::error("Error in simpanFile: " . $e->getMessage());
            throw $e;
        }
    }

    private function hapusFile(array $fileIds): bool
    {
        try {
            $deleteFileUrl = "https://api.mitedrive.com/api/files/delete";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $deleteFileUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['ids' => $fileIds]));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Eksekusi request
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200) {
                Log::error("API Delete File Error: " . $response);
                throw new Exception("Gagal menghapus file.");
            }

            return true;
        } catch (Exception $e) {
            Log::error("Error in hapusFile: " . $e->getMessage());
            throw $e;
        }
    }
}