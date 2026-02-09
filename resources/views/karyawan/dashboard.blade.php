@extends('layouts.app')

@section('content')
    {{-- 1. LOGIC DATA --}}
    @php
        $user = auth()->user();
        $hari_ini = date('Y-m-d');
        
        // FIX: Gunakan jadwal_hari_ini dari controller (hasil input admin)
        // Jika admin set OFF di jadwal_shift, maka status akan 'OFF'
        $is_off_dari_jadwal = ($jadwal_hari_ini && strtoupper($jadwal_hari_ini->status) == 'OFF');
        
        // Ambil nama shift: Prioritas dari jadwal_shift admin, kalau tidak ada baru dari default user
        $shift_display = 'TIDAK ADA SHIFT';
        if ($is_off_dari_jadwal) {
            $shift_display = 'LIBUR (OFF)';
        } elseif ($jadwal_hari_ini && $jadwal_hari_ini->nama_shift) {
            $shift_display = strtoupper($jadwal_hari_ini->nama_shift);
        } elseif ($user->shift) {
            $shift_display = strtoupper($user->shift->nama_shift);
        }

        // Penentuan Akhir apakah hari ini libur
        $libur_hari_ini = $is_off_dari_jadwal || str_contains($shift_display, 'OFF') || str_contains($shift_display, 'LIBUR'); 
        $pesan_status = $libur_hari_ini ? 'Hari Libur / Off' : 'Jadwal Kerja Normal';

        // Data statistik tetap sama
        $jml_hadir = \App\Models\Presensi::where('user_id', $user->id)
                            ->whereMonth('tanggal', date('m'))
                            ->whereYear('tanggal', date('Y'))
                            ->where('status', 'Hadir')
                            ->count();
        
        $jml_izin = \App\Models\Izin::where('user_id', $user->id)
                            ->whereMonth('tanggal_mulai', date('m')) 
                            ->whereYear('tanggal_mulai', date('Y'))
                            ->where('status', 'Disetujui') 
                            ->count();
    @endphp

    <style>
        #my_camera {
            width: 100% !important;
            height: 100% !important;
            background-color: #0f172a;
            border-radius: 2rem;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #my_camera video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important; 
            transform: scaleX(-1);
        }
        .scan-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to bottom, transparent, #4f46e5);
            animation: scan 3s linear infinite;
            z-index: 10;
            display: {{ (!$libur_hari_ini && (!$absen_hari_ini || !$absen_hari_ini->jam_pulang)) ? 'block' : 'none' }};
        }
        @keyframes scan {
            0% { top: 0; }
            100% { top: 100%; }
        }
    </style>

    <div class="max-w-4xl mx-auto space-y-6 pb-40 lg:pb-8 px-4">
        
        {{-- Header Card Premium --}}
        <div class="relative overflow-hidden bg-slate-900 rounded-[2.5rem] p-8 shadow-2xl border border-slate-800">
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-indigo-600/20 rounded-full blur-[100px]"></div>
            <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-blue-600/10 rounded-full blur-[80px]"></div>
            
            <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <div class="relative">
                        <img src="{{ $user->foto ? asset('uploads/profiles/'.$user->foto) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=4f46e5&color=fff' }}" 
                             class="w-20 h-20 rounded-3xl object-cover ring-4 ring-slate-800 shadow-2xl">
                        <div class="absolute -bottom-1 -right-1 w-6 h-6 {{ $libur_hari_ini ? 'bg-rose-500' : 'bg-emerald-500' }} border-4 border-slate-900 rounded-full shadow-lg"></div>
                    </div>
                    <div class="text-center md:text-left">
                        
                        <h3 class="text-white text-2xl font-black italic uppercase leading-none">
                            Selamat {{ \Carbon\Carbon::now()->format('H') < 11 ? 'Pagi' : (\Carbon\Carbon::now()->format('H') < 15 ? 'Siang' : (\Carbon\Carbon::now()->format('H') < 18 ? 'Sore' : 'Malam')) }}, {{ explode(' ', trim($user->name))[0] }}!
                        </h3>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="px-3 py-1 bg-slate-800 rounded-full text-[9px] font-black text-slate-400 uppercase tracking-widest border border-slate-700">
                                {{ $user->jabatan ?? 'Staf' }}
                            </span>
                            @if($libur_hari_ini)
                                <span class="px-3 py-1 bg-rose-500/10 rounded-full text-[9px] font-black text-rose-400 uppercase tracking-widest border border-rose-500/20">
                                    OFF / LIBUR
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="bg-white/5 backdrop-blur-xl p-5 rounded-[2rem] border border-white/10 text-center min-w-[160px]">
                    <p id="realtime-clock" class="text-3xl font-black text-white tracking-tighter leading-none">00:00:00</p>
                    <p class="text-[9px] font-black text-indigo-300 uppercase mt-2 tracking-widest">{{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</p>
                </div>
            </div>
        </div>

        {{-- Statistik Ringkas --}}
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 text-center group hover:border-indigo-200 transition-all">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Hadir (Bulan Ini)</p>
                <p class="text-2xl font-black text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $jml_hadir }}</p>
            </div>
            <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 text-center group hover:border-amber-200 transition-all">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Izin / Sakit</p>
                <p class="text-2xl font-black text-slate-800 group-hover:text-amber-500 transition-colors">{{ $jml_izin }}</p>
            </div>
        </div>

        {{-- Area Utama: Kamera & Detail Absensi --}}
        <div class="bg-white rounded-[3rem] p-8 shadow-xl border border-slate-100 overflow-hidden relative">
            <div class="grid md:grid-cols-2 gap-10 items-center">
                <div class="relative">
                    @if(!$libur_hari_ini && (!$absen_hari_ini || !$absen_hari_ini->jam_pulang))
                        <div class="w-full aspect-video bg-slate-950 rounded-[2.5rem] overflow-hidden border-[8px] border-slate-50 shadow-2xl relative group">
                            <div class="scan-line"></div>
                            <input type="hidden" id="lokasi" name="lokasi">
                            <div id="my_camera"></div>
                            <div class="absolute bottom-4 left-4 right-4 flex justify-between items-center z-20">
                                <span class="bg-black/50 backdrop-blur-md text-[8px] text-white px-3 py-1 rounded-full uppercase font-bold tracking-widest border border-white/10">Live Camera</span>
                                <div class="w-2 h-2 bg-rose-500 rounded-full animate-ping"></div>
                            </div>
                        </div>
                    @else
                        <div class="w-full aspect-video bg-slate-50 rounded-[2.5rem] flex flex-col items-center justify-center border-2 border-dashed border-slate-200 group transition-all text-center px-6">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm mb-4">
                                @if($libur_hari_ini)
                                    <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                @else
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                @endif
                            </div>
                            <p class="text-[10px] font-black text-slate-400 uppercase italic tracking-widest">
                                {{ $libur_hari_ini ? 'Selamat Beristirahat' : 'Sistem Presensi Terkunci' }}
                            </p>
                        </div>
                    @endif
                </div>

                <div class="space-y-8">
                    <div>
                        <p class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.2em] mb-4">Informasi Jadwal</p>
                        <div class="bg-slate-50 rounded-[2rem] p-6 border border-slate-100">
                            @if($libur_hari_ini)
                                <div class="text-center">
                                    <h4 class="text-xl font-black text-slate-800 uppercase italic">Enjoy Your Day! ☕</h4>
                                    <p class="text-[9px] font-bold text-rose-500 uppercase mt-1">{{ $pesan_status }}</p>
                                </div>
                            @else
                                <div class="flex justify-around items-center divide-x divide-slate-200">
                                    <div class="text-center px-4">
                                        <p class="text-[9px] font-bold text-slate-400 uppercase mb-1">Shift</p>
                                        <p class="text-sm font-black text-slate-800">{{ $shift_display }}</p>
                                    </div>
                                    <div class="text-center px-4">
                                        <p class="text-[9px] font-bold text-slate-400 uppercase mb-1">Masuk</p>
                                        <p class="text-sm font-black text-slate-800">{{ $jadwal_hari_ini->jam_masuk ?? ($user->shift->jam_masuk ?? '--:--') }}</p>
                                    </div>
                                    <div class="text-center px-4">
                                        <p class="text-[9px] font-bold text-slate-400 uppercase mb-1">Pulang</p>
                                        <p class="text-sm font-black text-slate-800">{{ $jadwal_hari_ini->jam_pulang ?? ($user->shift->jam_pulang ?? '--:--') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-5 bg-indigo-50 border border-indigo-100 rounded-3xl text-center">
                            <p class="text-[9px] font-black text-indigo-400 uppercase mb-1">Absen Masuk</p>
                            <p class="text-xl font-black text-indigo-900">{{ $absen_hari_ini ? substr($absen_hari_ini->jam_masuk, 0, 5) : '--:--' }}</p>
                        </div>
                        <div class="p-5 bg-slate-50 border border-slate-100 rounded-3xl text-center">
                            <p class="text-[9px] font-black text-slate-400 uppercase mb-1">Absen Pulang</p>
                            <p class="text-xl font-black text-slate-800">{{ ($absen_hari_ini && $absen_hari_ini->jam_pulang) ? substr($absen_hari_ini->jam_pulang, 0, 5) : '--:--' }}</p>
                        </div>
                    </div>

                    @if($libur_hari_ini)
                        <div class="w-full bg-rose-50 text-rose-400 h-16 rounded-2xl flex items-center justify-center font-black uppercase text-[10px] tracking-widest border border-rose-100">Status: LIBUR (OFF)</div>
                    @elseif(!$absen_hari_ini)
                        <button onclick="ambilFoto()" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white h-16 rounded-[1.5rem] font-black uppercase tracking-widest shadow-xl shadow-indigo-200 transition-all active:scale-95 flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            Presensi Masuk
                        </button>
                    @elseif(!$absen_hari_ini->jam_pulang)
                        <button onclick="ambilFoto()" class="w-full bg-slate-900 hover:bg-rose-600 text-white h-16 rounded-[1.5rem] font-black uppercase tracking-widest shadow-xl shadow-slate-200 transition-all active:scale-95 flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7"></path></svg>
                            Presensi Pulang
                        </button>
                    @else
                        <div class="w-full bg-emerald-50 text-emerald-600 border border-emerald-100 h-16 rounded-[1.5rem] flex items-center justify-center font-black uppercase text-[10px] tracking-widest">Tugas Selesai ✅</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Riwayat Section --}}
        <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
            <h3 class="text-[11px] font-black text-slate-800 uppercase tracking-[0.2em] italic mb-6">Aktifitas Terakhir</h3>
            <div class="grid gap-3">
                @forelse($riwayat_pribadi as $h)
                <div class="flex items-center justify-between p-4 bg-slate-50 hover:bg-indigo-50/30 transition-colors rounded-2xl border border-transparent hover:border-indigo-100">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white rounded-xl flex flex-col items-center justify-center shadow-sm border border-slate-100 text-slate-800">
                            <span class="text-[10px] font-black leading-none">{{ \Carbon\Carbon::parse($h->tanggal)->format('d') }}</span>
                            <span class="text-[8px] font-bold uppercase text-slate-400">{{ \Carbon\Carbon::parse($h->tanggal)->format('M') }}</span>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-800 uppercase tracking-tighter">{{ \Carbon\Carbon::parse($h->tanggal)->isoFormat('dddd') }}</p>
                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-600 rounded text-[8px] font-black uppercase">HADIR</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-slate-700 italic font-mono">{{ substr($h->jam_masuk, 0, 5) }} - {{ $h->jam_pulang ? substr($h->jam_pulang, 0, 5) : '--:--' }}</p>
                    </div>
                </div>
                @empty
                <p class="text-center text-slate-400 text-[10px] font-bold uppercase py-4">Belum ada riwayat</p>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        function updateClock() {
            const clockElement = document.getElementById('realtime-clock');
            if (clockElement) {
                const now = new Date();
                const h = String(now.getHours()).padStart(2, '0');
                const m = String(now.getMinutes()).padStart(2, '0');
                const s = String(now.getSeconds()).padStart(2, '0');
                clockElement.textContent = `${h}:${m}:${s}`;
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        @if(!$libur_hari_ini && (!$absen_hari_ini || !$absen_hari_ini->jam_pulang))
            Webcam.set({
                width: 640,
                height: 480,
                dest_width: 640,
                dest_height: 480,
                image_format: 'jpeg',
                jpeg_quality: 90,
                force_flash: false,
                flip_horiz: true,
                fps: 45
            });

            // Re-try attach jika gagal (mengatasi layar gelap)
            Webcam.attach('#my_camera');
            
            Webcam.on('error', function(err) {
                console.error("Kamera Error: ", err);
                document.getElementById('my_camera').innerHTML = `<p class="text-white text-[10px] p-4 text-center">Gagal mengakses kamera. Pastikan izin kamera aktif & gunakan HTTPS.</p>`;
            });
        @endif
    </script>
@endsection