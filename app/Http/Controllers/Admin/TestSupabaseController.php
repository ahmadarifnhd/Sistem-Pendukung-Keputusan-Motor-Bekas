<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

/**
 * Controller untuk testing Supabase configuration
 * 
 * Akses: /admin/test-supabase
 * 
 * Controller ini membantu debug konfigurasi Supabase tanpa perlu membuat motor
 */
class TestSupabaseController extends Controller
{
    public function index()
    {
        $config = [
            'supabase_url' => config('app.supabase_url'),
            'supabase_key' => config('app.supabase_key'),
            'supabase_bucket' => config('app.supabase_bucket'),
            'supabase_max_file_size' => config('app.supabase_max_file_size'),
            'app_env' => env('APP_ENV'),
            'app_debug' => env('APP_DEBUG'),
        ];

        // Cek apakah semua config terisi
        $isConfigured = !empty($config['supabase_url'])
            && !empty($config['supabase_key'])
            && !empty($config['supabase_bucket']);

        return view('admin.test-supabase', [
            'config' => $config,
            'isConfigured' => $isConfigured
        ]);
    }

    public function testUpload(Request $request)
    {
        if (!$request->hasFile('test_image')) {
            return back()->with('error', 'Pilih file untuk di-test');
        }

        $supabaseService = app(\App\Services\SupabaseService::class);
        $result = $supabaseService->uploadFile($request->file('test_image'), 'test');

        if ($result['success']) {
            return back()->with('success', 'Upload berhasil! URL: ' . $result['url']);
        } else {
            return back()->with('error', 'Upload gagal: ' . $result['error']);
        }
    }

    public function logs()
    {
        $logFile = storage_path('logs/laravel.log');

        if (!file_exists($logFile)) {
            $content = 'Log file belum ada';
        } else {
            $content = file_get_contents($logFile);
            // Ambil 50 baris terakhir
            $lines = explode("\n", $content);
            $lines = array_slice($lines, -50);
            $content = implode("\n", $lines);
        }

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }
}
