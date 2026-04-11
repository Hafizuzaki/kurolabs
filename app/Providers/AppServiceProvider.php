<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Ensure storage symlink exists
        $storagePath = storage_path('app/public');
        $linkPath = public_path('storage');
        
        if (!File::exists($linkPath)) {
            // Create symlink if it doesn't exist
            @symlink($storagePath, $linkPath);
        }
    }
}
