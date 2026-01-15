<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\SupabaseService;

class SupabaseTestController extends Controller
{
    protected $supabaseService;

    public function __construct(SupabaseService $supabaseService)
    {
        $this->supabaseService = $supabaseService;
    }

    /**
     * Test koneksi ke Supabase
     * Route: /admin/supabase-test
     */
    public function test()
    {
        $supabaseUrl = config('app.supabase_url');
        $supabaseKey = config('app.supabase_key');
        $bucket = config('app.supabase_bucket');
        $maxFileSize = config('app.supabase_max_file_size');

        // Validasi config
        $config = [
            'SUPABASE_URL' => $supabaseUrl ? '✅ Configured' : '❌ Missing',
            'SUPABASE_KEY' => $supabaseKey ? '✅ Configured' : '❌ Missing',
            'SUPABASE_BUCKET' => $bucket ? '✅ ' . $bucket : '❌ Missing',
            'SUPABASE_MAX_FILE_SIZE' => $maxFileSize ? '✅ ' . ($maxFileSize / 1024 / 1024) . 'MB' : '❌ Missing',
        ];

        return view('admin.supabase-test', compact('config', 'supabaseUrl'));
    }

    /**
     * Test upload file
     * Route: POST /admin/supabase-test-upload
     */
    public function testUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:5120' // Max 5MB
        ]);

        $result = $this->supabaseService->uploadFile($request->file('file'), 'test-uploads');

        if ($result['success']) {
            return back()->with([
                'message' => 'Upload berhasil!',
                'file_url' => $result['url'],
                'alert-type' => 'success'
            ]);
        } else {
            return back()->withErrors([
                'file' => 'Upload gagal: ' . $result['error']
            ]);
        }
    }
}
