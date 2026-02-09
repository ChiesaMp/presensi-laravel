<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB; // Tambahkan ini

class SettingController extends Controller
{
    public function index()
    {
        if (strcasecmp(auth()->user()->peran, 'admin') !== 0) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Ambil data pertama dari tabel konfigurasi_lokasi
        $setting = Setting::first();
        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        if (strcasecmp(auth()->user()->peran, 'admin') !== 0) {
            abort(403);
        }

        $request->validate([
            'nama_kantor' => 'required|string|max:255',
            'latitude'    => 'required',
            'longitude'   => 'required',
            'radius'      => 'required|integer',
            'logo'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 1. Ambil data lama untuk urusan hapus logo
        $setting = \DB::table('konfigurasi_lokasi')->where('id', 1)->first();

        // 2. Siapkan array data
        $data = [
            'nama_kantor'   => $request->nama_kantor,
            'radius'        => $request->radius,
            'lokasi_kantor' => $request->latitude . ',' . $request->longitude, // Simpan ke kolom gabungan
            'updated_at'    => now(),
        ];

        // 3. Logika Logo
        if ($request->hasFile('logo')) {
            // Buat folder jika belum ada
            if (!File::isDirectory(public_path('uploads/logos'))) {
                File::makeDirectory(public_path('uploads/logos'), 0777, true, true);
            }

            // Hapus logo lama
            if ($setting->logo && File::exists(public_path('uploads/logos/' . $setting->logo))) {
                File::delete(public_path('uploads/logos/' . $setting->logo));
            }

            $file = $request->file('logo');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/logos'), $nama_file);
            
            $data['logo'] = $nama_file;
        }

        // 4. PAKSA UPDATE PADA ID 1
        // Ini akan memastikan baris 'Kantor Barat' yang ID-nya 1 tertimpa
        DB::table('konfigurasi_lokasi')->updateOrInsert(
            ['id' => 1], // Cari ID 1
            $data        // Update dengan data ini
        );

        return back()->with('success', 'Pengaturan berhasil disinkronkan ke Database!');
    }
}