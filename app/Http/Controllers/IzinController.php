<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class IzinController extends Controller
{
    /**
     * Halaman Utama Izin (Admin)
     */
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $pengajuan_izin = Izin::with('user')
            ->where('status', 'Pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $riwayat_izin = Izin::with('user')
            ->whereIn('status', ['Disetujui', 'Ditolak'])
            ->whereMonth('tanggal_mulai', $bulan)
            ->whereYear('tanggal_mulai', $tahun)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('izin.index', compact('pengajuan_izin', 'riwayat_izin'));
    }

    /**
     * Halaman Riwayat Izin Saya (Karyawan)
     */
    public function create()
    {
        $riwayat_saya = Izin::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();
            
        return view('izin.create', compact('riwayat_saya'));
    }

    /**
     * Simpan Pengajuan Izin Baru (Karyawan)
     */
    public function store(Request $request)
    {
        $request->validate([
            'tgl_mulai'   => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'status'      => 'required|in:Izin,Sakit',
            'keterangan'  => 'required|string|max:255',
            'bukti_izin'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            DB::beginTransaction();

            $nama_file = null;
            if ($request->hasFile('bukti_izin')) {
                $file = $request->file('bukti_izin');
                $nama_file = strtolower($request->status) . '_' . auth()->id() . '_' . time() . '.' . $file->getClientOriginalExtension();
                
                $tujuan_upload = public_path('uploads/izin');
                
                if (!File::isDirectory($tujuan_upload)) {
                    File::makeDirectory($tujuan_upload, 0777, true, true);
                }

                $file->move($tujuan_upload, $nama_file);
            }

            Izin::create([
                'user_id'         => auth()->id(),
                'tanggal_mulai'   => $request->tgl_mulai,
                'tanggal_selesai' => $request->tgl_selesai,
                'tipe'            => $request->status, 
                'alasan'          => $request->keterangan,
                'lampiran'        => $nama_file,
                'status'          => 'Pending',
            ]);

            DB::commit();
            return redirect()->route('izin.create')->with('success', 'Pengajuan izin berhasil dikirim!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Approve Izin (Admin)
     */
    public function approve($id)
    {
        try {
            DB::beginTransaction();

            $izin = Izin::findOrFail($id);
            $izin->update(['status' => 'Disetujui']);

            $period = CarbonPeriod::create($izin->tanggal_mulai, $izin->tanggal_selesai);
            
            foreach ($period as $date) {
                Presensi::updateOrCreate(
                    [
                        'user_id' => $izin->user_id,
                        'tanggal' => $date->format('Y-m-d'),
                    ],
                    [
                        'status'      => ucfirst($izin->tipe), 
                        'jam_masuk'   => null,
                        'jam_pulang'  => null,
                        'keterangan'  => 'Izin: ' . $izin->alasan,
                    ]
                );
            }

            DB::commit();
            return back()->with('success', 'Pengajuan berhasil disetujui dan data presensi telah diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    /**
     * Reject Izin (Admin)
     */
    public function reject($id)
    {
        try {
            Izin::findOrFail($id)->update(['status' => 'Ditolak']);
            return back()->with('success', 'Pengajuan izin telah ditolak.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses penolakan.');
        }
    }

    /**
     * Hapus Data Izin
     */
    public function destroy($id)
    {
        $izin = Izin::findOrFail($id);
        $user = auth()->user();

        // VALIDASI KEAMANAN: Menggunakan kolom 'peran' sesuai model User Anda
        // Kita gunakan strtolower dan trim untuk menghindari salah ketik di database
        $peranUser = strtolower(trim($user->peran));

        if ($peranUser !== 'admin') {
            // Jika bukan admin, hanya boleh hapus milik sendiri yang masih Pending
            if ($izin->user_id !== $user->id || $izin->status !== 'Pending') {
                return back()->with('error', 'Akses ditolak. Anda tidak memiliki otoritas menghapus data ini.');
            }
        }

        try {
            DB::beginTransaction();

            // 1. Hapus file fisik lampiran jika ada
            if ($izin->lampiran) {
                $file_path = public_path('uploads/izin/' . $izin->lampiran);
                if (File::exists($file_path)) {
                    File::delete($file_path);
                }
            }

            // 2. Jika status sebelumnya Disetujui, hapus juga record presensinya
            if ($izin->status === 'Disetujui') {
                Presensi::where('user_id', $izin->user_id)
                    ->whereBetween('tanggal', [$izin->tanggal_mulai, $izin->tanggal_selesai])
                    ->delete();
            }

            // 3. Hapus record Izin
            $izin->delete();

            DB::commit();
            return redirect()->route('izin.index')->with('success', 'Data riwayat izin berhasil dihapus permanen.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}