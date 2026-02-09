<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan sudah install dompdf

class JadwalShiftController extends Controller
{
    public function index(Request $request)
    {
        $users = User::whereIn('peran', ['karyawan', 'Staff', 'Manager'])->get();
        $shifts = DB::table('shifts')->get();
        
        $startOfWeek = $request->start_date ? Carbon::parse($request->start_date)->startOfWeek() : Carbon::now()->startOfWeek();
        $endOfWeek = $startOfWeek->copy()->addDays(6);

        $existingJadwal = DB::table('jadwal_shift')
            ->join('users', 'jadwal_shift.user_id', '=', 'users.id')
            ->leftJoin('shifts', 'jadwal_shift.shift_id', '=', 'shifts.id')
            ->whereBetween('tanggal', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->select('jadwal_shift.*', 'users.name', 'shifts.nama_shift')
            ->get();

        return view('admin.jadwal_shift.index', compact('users', 'shifts', 'startOfWeek', 'endOfWeek', 'existingJadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'jadwal' => 'required|array',
        ]);

        foreach ($request->jadwal as $tanggal => $data) {
            DB::table('jadwal_shift')->updateOrInsert(
                ['user_id' => $request->user_id, 'tanggal' => $tanggal],
                [
                    'shift_id' => $data['shift_id'] ?? null,
                    'status' => $data['status'],
                    'updated_at' => now()
                ]
            );
        }

        return redirect()->back()->with('success', 'Jadwal mingguan berhasil disimpan!');
    }

    // FUNGSI EXPORT YANG SUDAH DIPERBAIKI
    public function exportPdf(Request $request)
    {
        $startOfWeek = $request->start_date ? Carbon::parse($request->start_date)->startOfWeek() : Carbon::now()->startOfWeek();
        $endOfWeek = $startOfWeek->copy()->addDays(6);
        
        $users = User::whereIn('peran', ['karyawan', 'Staff', 'Manager'])->get();
        
        // Ambil data dari tabel jadwal_shift (BUKAN tabel shifts langsung)
        $jadwal = DB::table('jadwal_shift')
            ->leftJoin('shifts', 'jadwal_shift.shift_id', '=', 'shifts.id')
            ->whereBetween('tanggal', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->select('jadwal_shift.*', 'shifts.nama_shift', 'shifts.jam_masuk', 'shifts.jam_pulang')
            ->get();

        $pdf = Pdf::loadView('admin.jadwal_shift.pdf', compact('users', 'jadwal', 'startOfWeek', 'endOfWeek'));
        
        return $pdf->download('Jadwal-Shift-'. $startOfWeek->format('d-M-Y') .'.pdf');
    }
}