<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supabase Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk koneksi ke Supabase Storage
    |
    */

    'url' => env('SUPABASE_URL'),
    'key' => env('SUPABASE_KEY'),
    'bucket' => env('SUPABASE_BUCKET', 'motor-images'),
    'max_file_size' => env('SUPABASE_MAX_FILE_SIZE', 5242880), // 5MB default
];
