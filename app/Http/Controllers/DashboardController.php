<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Presensi;
use App\Models\Izin; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $hariIni = Carbon::today();
        $isAdmin = (strtolower($user->peran) === 'admin');

        $absen_hari_ini = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', $hariIni)
            ->first();

        if ($isAdmin) {
            return $this->adminDashboard($absen_hari_ini, $hariIni, $request);
        }

        return $this->karyawanDashboard($absen_hari_ini, $hariIni);
    }

    private function adminDashboard($absen_hari_ini, $hariIni, $request)
    {
        if ($request->has('start_date') && $request->start_date != '') {
            $dateContext = Carbon::parse($request->start_date);
        } else {
            $dateContext = Carbon::now();
        }

        if (!$request->has('start_date') && $dateContext->isSunday()) {
            $startOfWeek = $dateContext->copy()->addDay()->startOfWeek();
        } else {
            $startOfWeek = $dateContext->copy()->startOfWeek(Carbon::MONDAY);
        }

        $endOfWeek = $startOfWeek->copy()->addDays(6);

        $existingJadwal = DB::table('jadwal_shift')
            ->leftJoin('shifts', 'jadwal_shift.shift_id', '=', 'shifts.id')
            ->select('jadwal_shift.*', 'shifts.nama_shift')
            ->whereBetween('tanggal', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->get();

        $users = User::whereIn('peran', ['karyawan', 'Staff', 'Manager'])
                    ->orderBy('name', 'asc')
                    ->get();

        $presensi_terbaru = Presensi::with('user')
            ->leftJoin('izins', function($join) {
                $join->on('presensi.user_id', '=', 'izins.user_id')
                     ->on('presensi.tanggal', '=', 'izins.tanggal_mulai');
            })
            ->select('presensi.*', 'izins.lampiran as lampiran') 
            ->whereDate('presensi.tanggal', $hariIni)
            ->latest('presensi.created_at')
            ->take(6) 
            ->get();

        $data = [
            'startOfWeek'      => $startOfWeek,
            'existingJadwal'   => $existingJadwal,
            'users'            => $users,
            'total_karyawan'   => User::whereRaw('LOWER(peran) != ?', ['admin'])->count(),
            'total_hadir'      => Presensi::whereDate('tanggal', $hariIni)->whereNotNull('jam_masuk')->count(),
            'total_pending'    => Izin::where('status', 'Pending')->count(),
            'total_izin_sakit' => Izin::where('status', 'Disetujui')
                                    ->whereDate('tanggal_mulai', '<=', $hariIni)
                                    ->whereDate('tanggal_selesai', '>=', $hariIni)
                                    ->count(),
            'presensi_terbaru' => $presensi_terbaru,
            'absen_hari_ini'   => $absen_hari_ini
        ];

        return view('admin.dashboard', $data);
    }

    private function karyawanDashboard($absen_hari_ini, $hariIni)
    {
        $user = auth()->user();

        // FIX: Mengambil jadwal shift Melwanda hari ini agar status 'OFF' terbaca
        $jadwal_hari_ini = DB::table('jadwal_shift')
            ->leftJoin('shifts', 'jadwal_shift.shift_id', '=', 'shifts.id')
            ->where('user_id', $user->id)
            ->whereDate('tanggal', $hariIni)
            ->select('jadwal_shift.*', 'shifts.nama_shift')
            ->first();

        $data = [
            'user'            => $user,
            'jadwal_hari_ini' => $jadwal_hari_ini, // Data ini penting untuk cek status OFF
            'absen_hari_ini'  => $absen_hari_ini,
            'riwayat_pribadi' => Presensi::where('user_id', $user->id)->latest('tanggal')->take(7)->get(),
            'riwayat_izin'    => Izin::where('user_id', $user->id)->latest()->take(5)->get()
        ];

        return view('karyawan.dashboard', $data);
    }
}