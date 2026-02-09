<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\PengajuanAbsenController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\JadwalShiftController;

Route::get('/', function () {
    return view('welcome');
});

// Bungkus semua yang butuh login di sini
Route::middleware('auth')->group(function () {
    
    // --- DASHBOARD ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- REGISTER ---
    Route::get('/register', function() {return redirect('/login')->with('error', 'Registrasi mandiri tidak tersedia.');});
    Route::post('/register', function() {return redirect('/login');});

    // --- PROFILE ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // --- PRESENSI (ABSENSI) ---
    Route::post('/presensi/masuk', [PresensiController::class, 'simpanAbsen'])->name('presensi.masuk');
    Route::post('/presensi/pulang', [PresensiController::class, 'simpanAbsen'])->name('presensi.pulang'); 
    Route::delete('/presensi/hapus/{id}', [PresensiController::class, 'destroy'])->name('presensi.hapus');
    Route::post('/presensi/simpan', [PresensiController::class, 'simpanAbsen'])->name('presensi.simpan');
    Route::get('/presensi/export-pdf', [PresensiController::class, 'exportPdf'])->name('presensi.exportPdf');
    Route::get('/presensi/export-pdf-personal/{id}', [PresensiController::class, 'exportPdfPersonal'])->name('presensi.exportPdfPersonal');

    /// --- SETTINGS ADMIN ---
    Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings');
    // NOTE: Baris update ke SettingController dihapus karena bentrok dengan PresensiController

    // --- KELOLA KARYAWAN (ADMIN) ---
    Route::get('/admin/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::post('/admin/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::put('/admin/karyawan/{id}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/admin/karyawan/{id}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');

    // --- PERIZINAN (IZIN) ---
    Route::get('/izin', [IzinController::class, 'index'])->name('izin.index');
    Route::get('/izin/create', [IzinController::class, 'create'])->name('izin.create');
    Route::post('/izin/store', [IzinController::class, 'store'])->name('izin.store');
    Route::post('/izin/approve/{id}', [IzinController::class, 'approve'])->name('izin.approve');
    Route::post('/izin/reject/{id}', [IzinController::class, 'reject'])->name('izin.reject');
    Route::delete('/izin/{id}', [IzinController::class, 'destroy'])->name('izin.destroy');
    Route::get('/admin/izin', [IzinController::class, 'index'])->name('admin.izin.index');

    // --- PENGAJUAN ABSENSI --- 
    Route::get('/pengajuan-absen/create', [PengajuanAbsenController::class, 'create'])->name('pengajuan-absen.create');
    Route::post('/pengajuan-absen/store', [PengajuanAbsenController::class, 'store'])->name('pengajuan-absen.store');
    Route::get('/admin/pengajuan', [PengajuanAbsenController::class, 'index'])->name('admin.pengajuan.index');
    Route::post('/admin/pengajuan/{id}/proses', [PengajuanAbsenController::class, 'proses'])->name('admin.pengajuan.proses');

    // --- SHIFT ---
    Route::get('/admin/shift', [ShiftController::class, 'index'])->name('shift.index');
    Route::post('/admin/shift/store', [ShiftController::class, 'store'])->name('shift.store');
    Route::delete('/admin/shift/{id}', [ShiftController::class, 'destroy'])->name('shift.destroy');
    Route::put('/admin/karyawan/{id}/update-shift', [KaryawanController::class, 'updateShift'])->name('karyawan.updateShift');

    // --- JADWAL SHIFT ---
    Route::get('/admin/jadwal-shift', [JadwalShiftController::class, 'index'])->name('jadwal_shift.index');
    Route::post('/admin/jadwal-shift/store', [JadwalShiftController::class, 'store'])->name('jadwal_shift.store');

    // --- HOLIDAY ---
    Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
    Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
    Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

    // --- KONFIGURASI LOKASI (PETA) ---
    Route::get('/konfigurasi/lokasi', [PresensiController::class, 'editLokasi'])->name('konfigurasi.lokasi');
    Route::post('/konfigurasi/update-lokasi', [PresensiController::class, 'updateLokasi'])->name('konfigurasi.update-lokasi');

    // --- PENGATURAN KANTOR (NAMA & LOGO) ---
    // Rute tunggal untuk update setting kantor via PresensiController
    Route::post('/admin/settings/update', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('admin.settings.update');
});

require __DIR__.'/auth.php';