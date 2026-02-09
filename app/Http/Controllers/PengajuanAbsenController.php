<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanAbsen;
use Illuminate\Support\Facades\Auth;
use App\Models\Presensi;

class PengajuanAbsenController extends Controller
{

    public function index ()
    {
        $pengajuan = PengajuanAbsen::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.pengajuan.index', compact('pengajuan'));
    }

    public function proses(Request $request, $id)
    {
        $p = PengajuanAbsen::findOrFail($id);

    if ($request->status == 'disetujui') {
        // Jika disetujui, OTOMATIS buatkan data di tabel Presensi
        Presensi::create([
            'user_id'    => $p->user_id,
            'tanggal'    => $p->tanggal,
            'jam_masuk'  => $p->jam_masuk,
            'jam_pulang' => $p->jam_pulang,
            'status'     => 'Hadir',
            'keterangan' => 'Disetujui Manual: ' . $p->jenis . ' (' . $p->alasan . ')',
            'foto_masuk' => 'manual_approval.jpg' // Labeling foto
        ]);
    }
        $p->update(['status' => $request->status]);
        return back()->with('pesan', 'Status pengajuan berhasil diperbarui!');  
    }

    public function create()
    {
    // Mengarahkan ke file resources/views/pengajuan_absen/create.blade.php
    return view('admin.pengajuan.create'); 
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'jenis' => 'required|in:lupa_absen,dinas_luar,kendala_teknis',
            'tanggal' => 'required|date',
            'jam_masuk' => 'required_if:jenis,lupa_absen,dinas_luar',
            'jam_pulang' => 'required_if:jenis,lupa_absen,dinas_luar',
            'alasan' => 'required|string|min:10',
        ], [
            'alasan.min' => 'Alasan terlalu singkat, tolong jelaskan lebih detail.',
            'jam_masuk.required_if' => 'Jam masuk harus diisi.',
            'jam_pulang.required_if' => 'Jam pulang harus diisi.',
        ]);

        try {
            // 2. Cek apakah sudah pernah mengajukan di tanggal yang sama (opsional)
            $cek = PengajuanAbsen::where('user_id', Auth::id())
                                ->where('tanggal', $request->tanggal)
                                ->where('status', 'pending')
                                ->first();
            
            if ($cek) {
                return back()->with('pesan_error', 'Kamu sudah memiliki pengajuan pending di tanggal tersebut.');
            }

            // 3. Simpan Data
            PengajuanAbsen::create([
                'user_id' => Auth::id(),
                'tanggal' => $request->tanggal,
                'jam_masuk' => $request->jam_masuk,
                'jam_pulang' => $request->jam_pulang,
                'jenis' => $request->jenis,
                'alasan' => $request->alasan,
                'status' => 'pending'
            ]);

            return back()->with('pesan', 'Pengajuan absen berhasil dikirim! Silakan tunggu konfirmasi admin.');

        } catch (\Exception $e) {
            return back()->with('pesan_error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}