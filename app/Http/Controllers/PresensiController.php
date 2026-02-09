<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\User;
use App\Models\KonfigurasiLokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PresensiController extends Controller 
{
    /**
     * TAMPILKAN HALAMAN SETTING LOKASI (ADMIN)
     */
    public function editLokasi()
    {
        $config = KonfigurasiLokasi::first() ?? new KonfigurasiLokasi();
        return view('konfigurasi.lokasi', compact('config'));
    }

    /**
     * SIMPAN PERUBAHAN LOKASI DARI PETA (ADMIN)
     */
    public function updateLokasi(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
            'radius' => 'required|numeric',
        ]);

        try {
            $lokasi = $request->latitude . "," . $request->longitude;
            
            DB::table('konfigurasi_lokasi')->updateOrInsert(
                ['id' => 1],
                [
                    'lokasi_kantor' => $lokasi,
                    'radius' => $request->radius,
                    'updated_at' => now()
                ]
            );

            return redirect()->route('admin.settings')->with('success', 'Titik GPS Kantor Berhasil Diperbarui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update lokasi: ' . $e->getMessage());
        }
    }

    /**
     * UPDATE PENGATURAN KANTOR (Nama, Radius, Logo)
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'nama_kantor' => 'required|string|max:255',
            'radius'      => 'required|numeric',
            'logo'        => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        try {
            $setting = DB::table('konfigurasi_lokasi')->first();
            $id = $setting ? $setting->id : 1;

            $data = [
                'nama_kantor' => $request->nama_kantor,
                'radius'      => $request->radius,
                'updated_at'  => now(),
            ];

            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $nama_logo = "logo_" . time() . "." . $file->getClientOriginalExtension();
                $tujuan_upload = public_path('uploads/logos');

                if (!File::isDirectory($tujuan_upload)) {
                    File::makeDirectory($tujuan_upload, 0777, true, true);
                }

                if ($setting && !empty($setting->logo)) {
                    $path_lama = $tujuan_upload . '/' . $setting->logo;
                    if (File::exists($path_lama)) {
                        File::delete($path_lama);
                    }
                }

                $file->move($tujuan_upload, $nama_logo);
                $data['logo'] = $nama_logo;
            }

            DB::table('konfigurasi_lokasi')->updateOrInsert(['id' => $id], $data);
            return back()->with('success', 'Pengaturan Kantor Berhasil Diperbarui!');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $earth_radius = 6371000; 
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earth_radius * $c; 
    }

    public function simpanAbsen(Request $request) 
    {
        $request->validate(['image' => 'required', 'lokasi' => 'required']);
        $user = auth()->user();
        $user_id = $user->id;
        $tanggal = date('Y-m-d');
        $jam     = date('H:i:s');
        
        $config = DB::table('konfigurasi_lokasi')->first();
        if (!$config || empty($config->lokasi_kantor)) {
            return response()->json(['status' => 'error', 'message' => 'Konfigurasi lokasi kantor belum diatur!']);
        }

        $lok_kantor = explode(",", $config->lokasi_kantor);
        $user_lok = explode(",", $request->lokasi);
        $jarak = $this->hitungJarak($lok_kantor[0], $lok_kantor[1], $user_lok[0], $user_lok[1]);

        if ($jarak > $config->radius) {
            return response()->json(['status' => 'error', 'message' => 'Di luar radius! Jarak: ' . round($jarak) . 'm']);
        }

        $cek = Presensi::where('user_id', $user_id)->where('tanggal', $tanggal)->first();

        try {
            $img = str_replace(['data:image/png;base64,', 'data:image/jpeg;base64,', ' '], ['', '', '+'], $request->image);
            $data_gambar = base64_decode($img);
            $tujuan_upload = public_path('uploads/absensi');

            if (!File::isDirectory($tujuan_upload)) {
                File::makeDirectory($tujuan_upload, 0777, true, true);
            }

            if ($cek) {
                if ($cek->jam_pulang != null) return response()->json(['status' => 'error', 'message' => 'Sudah absen pulang!']);
                $nama_file = $user_id . "_pulang_" . time() . ".png";
                File::put($tujuan_upload . '/' . $nama_file, $data_gambar);
                $cek->update(['jam_pulang' => $jam, 'foto_pulang' => $nama_file, 'lokasi_pulang' => $request->lokasi]);
                return response()->json(['status' => 'success', 'message' => 'Absen pulang berhasil!']);
            } else {
                $nama_file = $user_id . "_masuk_" . time() . ".png";
                File::put($tujuan_upload . '/' . $nama_file, $data_gambar);
                
                // --- LOGIKA SHIFT BERDASARKAN JADWAL MINGGUAN ---
                $jadwalMingguan = DB::table('jadwal_shift')
                    ->where('user_id', $user_id)
                    ->where('tanggal', $tanggal)
                    ->first();

                if ($jadwalMingguan && $jadwalMingguan->shift_id) {
                    $shift_id = $jadwalMingguan->shift_id;
                } else {
                    $shift_id = $user->shift_id; 
                }

                // Proteksi jika shift sama sekali belum diatur
                if (!$shift_id) {
                    return response()->json(['status' => 'error', 'message' => 'Shift Anda belum diatur oleh Admin!']);
                }

                Presensi::create([
                    'user_id' => $user_id, 
                    'tanggal' => $tanggal, 
                    'jam_masuk' => $jam, 
                    'foto_masuk' => $nama_file, 
                    'lokasi_masuk' => $request->lokasi,
                    'shift_id' => $shift_id, 
                    'status' => 'Hadir'
                ]);
                return response()->json(['status' => 'success', 'message' => 'Absen masuk berhasil!']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal simpan: ' . $e->getMessage()], 500);
        }
    }
    /**
     * Export PDF PERSONAL
     */
    public function exportPdfPersonal(Request $request, $id) 
    {
        $bulan_angka = (int)($request->bulan ?: date('m'));
        $tahun = (int)($request->tahun ?: date('Y'));
        $user = User::findOrFail($id);
        Carbon::setLocale('id');

        // Mengambil data presensi (Hadir, Izin, Sakit)
        $presensi = Presensi::where('user_id', $id) 
            ->whereMonth('tanggal', $bulan_angka)
            ->whereYear('tanggal', $tahun)
            ->get();

        // Mengambil data jadwal shift untuk mengecek status 'OFF'
        $jadwal_shift = DB::table('jadwal_shift')
            ->where('user_id', $id)
            ->whereMonth('tanggal', $bulan_angka)
            ->whereYear('tanggal', $tahun)
            ->get();

        $pengajuanManual = DB::table('pengajuan_absens')
            ->where('user_id', $id)
            ->whereMonth('tanggal', $bulan_angka)
            ->whereYear('tanggal', $tahun)
            ->where('status', 'disetujui')
            ->pluck('tanggal')
            ->toArray();

        $tanggalHadirReguler = $presensi->where('status', 'Hadir')->pluck('tanggal')->toArray();
        $gabungHadir = array_unique(array_merge($tanggalHadirReguler, $pengajuanManual));
        $totalHadir = count($gabungHadir);

        $totalIzinSakit = $presensi->whereIn('status', ['Izin', 'Sakit'])->count();

        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan_angka, $tahun);
        $hariBatas = ($bulan_angka == (int)date('m') && $tahun == (int)date('Y')) ? (int)date('d') : $jumlahHari;
        
        $totalAlpa = 0;
        $totalLibur = 0;

        // Loop dilakukan ke SELURUH HARI dalam bulan tersebut ($jumlahHari)
        for ($i = 1; $i <= $jumlahHari; $i++) {
            $tgl_cek = sprintf('%04d-%02d-%02d', $tahun, $bulan_angka, $i);
            
            $isHadir = in_array($tgl_cek, $gabungHadir);
            $isIzinSakit = $presensi->where('tanggal', $tgl_cek)->whereIn('status', ['Izin', 'Sakit'])->first();
            
            // Cek apakah di jadwal_shift admin disetel OFF
            $cekJadwal = $jadwal_shift->where('tanggal', $tgl_cek)->first();
            $isOff = ($cekJadwal && strtoupper($cekJadwal->status) == 'OFF');

            // 1. Hitung TOTAL LIBUR (Semua hari OFF dalam sebulan dihitung)
            if ($isOff) {
                $totalLibur++;
            }

            // 2. Hitung TOTAL ALPA (Hanya jika belum hadir/izin DAN tanggal sudah lewat/hari ini)
            if (!$isHadir && !$isIzinSakit && !$isOff && $i <= $hariBatas) { 
                $totalAlpa++; 
            }
        }

        $nama_bulan = Carbon::createFromDate($tahun, $bulan_angka, 1)->translatedFormat('F');

        $data = [
            'user'           => $user, 
            'presensi'       => $presensi, 
            'jadwal_shift'   => $jadwal_shift, 
            'nama_bulan'     => $nama_bulan,
            'bulan_angka'    => $bulan_angka, 
            'tahun'          => $tahun, 
            'totalHadir'     => $totalHadir,
            'totalIzinSakit' => $totalIzinSakit, 
            'totalAlpa'      => $totalAlpa,
            'totalLibur'     => $totalLibur
        ];

        $pdf = Pdf::loadView('presensi.pdf_personal', $data);
        $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download("Laporan_Presensi_{$user->name}_{$nama_bulan}.pdf");
    }
}