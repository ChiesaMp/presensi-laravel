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
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /**
         * PENGAMAN DEPLOYMENT:
         * Kode di bawah hanya akan jalan jika diakses lewat Browser.
         * Ini mencegah error "mysql.railway.internal failed" saat proses Build.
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

            // 2. View Composer untuk Data yang Butuh Auth
            View::composer('*', function ($view) {
                if (auth()->check()) {
                    $izinCount = Izin::where('status', 'pending')->count();
                    $absenCount = PengajuanAbsen::where('status', 'pending')->count();

                    $view->with([
                        'pengajuan_izin_count' => $izinCount,
                        'pengajuan_absen_count' => $absenCount
                    ]);
                }
            });
        }
    }
}