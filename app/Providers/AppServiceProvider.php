<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Izin;
use App\Models\Setting;
use App\Models\PengajuanAbsen;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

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
        /**
         * PENGAMAN UNTUK DEPLOYMENT
         * Kita cek apakah aplikasi sedang dijalankan via browser atau terminal.
         * Kode di dalam IF ini tidak akan jalan saat proses "Build" di Railway,
         * sehingga tidak akan menyebabkan error database.
         */
        if (!app()->runningInConsole()) {
            
            // 1. Bagikan Data Setting ke Semua View
            if (Schema::hasTable('settings')) {
                $setting = Setting::first() ?: new Setting();
                
                if (!$setting->exists) {
                    $setting->nama_kantor = 'Absensi Kita';
                    $setting->radius = 50;
                }

                View::share('setting', $setting);
            }

            // 2. View Composer untuk Data yang Butuh Auth (Login)
            View::composer('*', function ($view) {
                if (auth()->check()) {
                    // Hitung Izin Pending (Status 'pending')
                    $izinCount = Izin::where('status', 'pending')->count();
                    
                    // Hitung Pengajuan Absen Pending (Lupa Absen / Dinas Luar)
                    $absenCount = PengajuanAbsen::where('status', 'pending')->count();

                    // Kirim variabel ke sidebar/view
                    $view->with([
                        'pengajuan_izin_count' => $izinCount,
                        'pengajuan_absen_count' => $absenCount
                    ]);
                }
            });
        }
    }
}