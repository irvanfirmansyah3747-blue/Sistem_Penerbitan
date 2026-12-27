<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nama bulan & hari pada tampilan tanggal memakai Bahasa Indonesia (mis. "13 Des 2026")
        Carbon::setLocale('id');
    }
}
