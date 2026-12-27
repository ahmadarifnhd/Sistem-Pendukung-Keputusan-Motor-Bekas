<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Exception;
use GuzzleHttp\Client;

class SupabaseService
{
    private $supabaseUrl;
    private $supabaseKey;
    private $bucketName;
    private $maxFileSize;

    public function __construct()
    {
        $this->supabaseUrl = config('app.supabase_url');
        $this->supabaseKey = config('app.supabase_key');
        $this->bucketName = config('app.supabase_bucket');
        $this->maxFileSize = config('app.supabase_max_file_size', 5242880); // 5MB default
    }

    /**
     * Upload file ke Supabase Storage
     * 
     * @param object $file - File dari request
     * @param string $folder - Folder dalam bucket (opsional)
     * @return array - Array berisi 'success' (bool) dan 'url' atau 'error'
     */
    public function uploadFile($file, $folder = 'motors')
    {
        try {
            // Validasi credentials
            if (!$this->supabaseUrl || !$this->supabaseKey || !$this->bucketName) {
                return [
                    'success' => false,
                    'error' => 'Supabase credentials belum dikonfigurasi dengan benar di .env'
                ];
            }

            // Validasi file
            if (!$file || !$file->isValid()) {
                return [
                    'success' => false,
                    'error' => 'File tidak valid'
                ];
            }

            // Validasi ukuran file
            if ($file->getSize() > $this->maxFileSize) {
                return [
                    'success' => false,
                    'error' => 'Ukuran file terlalu besar. Maksimal ' . ($this->maxFileSize / 1024 / 1024) . 'MB'
                ];
            }

            // Validasi tipe file
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            if (!in_array($file->getMimeType(), $allowedMimes)) {
                return [
                    'success' => false,
                    'error' => 'Tipe file tidak didukung. Gunakan: JPG, PNG, WebP, atau GIF'
                ];
            }

            // Generate nama file unik
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $filePath = $folder . '/' . $filename;

            // PENTING: Baca file sebagai binary stream
            $fileStream = fopen($file->getRealPath(), 'r');
            $fileContent = fread($fileStream, filesize($file->getRealPath()));
            fclose($fileStream);

            // Build URL
            $uploadUrl = $this->supabaseUrl . '/storage/v1/object/' . $this->bucketName . '/' . $filePath;

            \Log::info('Supabase upload attempt', [
                'url' => $uploadUrl,
                'file' => $filePath,
                'size' => filesize($file->getRealPath()),
                'mime' => $file->getMimeType()
            ]);

            // Create Guzzle client dengan proper configuration
            // PENTING: Disable SSL verification untuk development
            $client = new Client([
                'verify' => false,  // Disable SSL verification
                'timeout' => 30,
            ]);

            // Upload file menggunakan raw body (binary)
            $response = $client->request('POST', $uploadUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->supabaseKey,
                    'Content-Type' => $file->getMimeType(),
                ],
                'body' => $fileContent,
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode !== 200) {
                $body = $response->getBody()->getContents();
                \Log::error('Supabase upload failed', [
                    'status' => $statusCode,
                    'body' => $body,
                    'file' => $filePath
                ]);

                return [
                    'success' => false,
                    'error' => 'Gagal upload ke Supabase (Status: ' . $statusCode . '). Response: ' . substr($body, 0, 200)
                ];
            }

            // Buat URL publik
            $publicUrl = $this->supabaseUrl . '/storage/v1/object/public/' . $this->bucketName . '/' . $filePath;

            \Log::info('File uploaded successfully', [
                'file' => $filePath,
                'url' => $publicUrl,
                'size' => filesize($file->getRealPath())
            ]);

            return [
                'success' => true,
                'url' => $publicUrl,
                'path' => $filePath
            ];
        } catch (Exception $e) {
            \Log::error('Supabase service exception', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'code' => $e->getCode()
            ]);
            return [
                'success' => false,
                'error' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Hapus file dari Supabase Storage
     * 
     * @param string $filePath - Path file di Supabase (format: folder/filename.ext)
     * @return bool
     */
    public function deleteFile($filePath)
    {
        try {
            if (!$filePath) {
                return false;
            }

            // Extract path dari URL jika diberikan URL lengkap
            if (str_contains($filePath, $this->supabaseUrl)) {
                $filePath = str_replace($this->supabaseUrl . '/storage/v1/object/public/' . $this->bucketName . '/', '', $filePath);
            }

            $deleteUrl = $this->supabaseUrl . '/storage/v1/object/' . $this->bucketName . '/' . $filePath;

            $client = new Client([
                'verify' => false,  // Disable SSL verification
                'timeout' => 30,
            ]);

            $response = $client->request('DELETE', $deleteUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->supabaseKey,
                ],
            ]);

            return $response->getStatusCode() === 200;
        } catch (Exception $e) {
            \Log::error('Supabase delete error', [
                'message' => $e->getMessage(),
                'file' => $filePath
            ]);
            return false;
        }
    }

    /**
     * Ganti file (hapus yang lama dan upload yang baru)
     * 
     * @param object $newFile - File baru
     * @param string $oldFilePath - Path file lama di Supabase
     * @param string $folder - Folder dalam bucket
     * @return array
     */
    public function replaceFile($newFile, $oldFilePath, $folder = 'motors')
    {
        // Hapus file lama
        if ($oldFilePath) {
            $this->deleteFile($oldFilePath);
        }

        // Upload file baru
        return $this->uploadFile($newFile, $folder);
    }

    /**
     * Validasi apakah file sudah diupload (cek URL valid)
     * 
     * @param string $url
     * @return bool
     */
    public function validateFileUrl($url)
    {
        try {
            $client = new Client([
                'verify' => false,  // Disable SSL verification
                'timeout' => 10,
            ]);

            $response = $client->request('HEAD', $url);
            return $response->getStatusCode() === 200;
        } catch (Exception $e) {
            return false;
        }
    }
}
