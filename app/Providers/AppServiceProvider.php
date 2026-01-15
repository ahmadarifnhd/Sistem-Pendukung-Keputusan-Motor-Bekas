<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Load Supabase config helper
        config([
            'app.supabase_url' => env('SUPABASE_URL'),
            'app.supabase_key' => env('SUPABASE_KEY'),
            'app.supabase_bucket' => env('SUPABASE_BUCKET'),
            'app.supabase_max_file_size' => env('SUPABASE_MAX_FILE_SIZE', 5242880),
        ]);
    }
}
