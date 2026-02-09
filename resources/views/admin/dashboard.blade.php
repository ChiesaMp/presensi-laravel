@extends('layouts.app')

@section('content')
<style>
    /* CSS Tambahan untuk merapikan foto di tabel */
    .foto-presensi {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    .foto-presensi:hover {
        transform: scale(2.5);
        z-index: 50;
        position: relative;
    }
    .label-foto {
        font-size: 8px;
        font-weight: 900;
        text-transform: uppercase;
        margin-top: 2px;
    }
</style>

<div class="p-6 sm:p-4 font-sans tracking-tight">
    <div class="max-w-7xl mx-auto">
        
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
            <div class="animate-in fade-in slide-in-from-left duration-700">
                <h1 class="text-4xl font-black text-slate-900 tracking-tighter mb-1">Dashboard Admin</h1>
                <p class="text-slate-500 font-medium flex items-center gap-2">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                    Selamat datang kembali, <span class="text-slate-800 font-bold">{{ auth()->user()->name }}</span>
                </p>
            </div>
            
            <div class="flex flex-col md:flex-row items-center gap-4">
                <form action="{{ route('dashboard') }}" method="GET" class="flex items-center gap-2 bg-white/80 backdrop-blur-md p-2 pl-4 rounded-[2rem] shadow-sm border border-white">
                    <span class="text-[9px] font-black uppercase text-slate-400">Lihat Minggu:</span>
                    <input type="date" name="start_date" value="{{ $startOfWeek->format('Y-m-d') }}" 
                        class="bg-transparent border-none text-xs font-black focus:ring-0 text-slate-700 w-32">
                    <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded-2xl text-[9px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-lg">
                        Cek
                    </button>
                </form>

                <div class="flex items-center gap-4 bg-white/80 backdrop-blur-md p-3 pr-6 rounded-[2rem] shadow-sm border border-white transition-all hover:shadow-md animate-in fade-in slide-in-from-right duration-700">
                    <div class="bg-gradient-to-tr from-indigo-600 to-violet-600 p-3 rounded-2xl text-white shadow-lg shadow-indigo-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase font-black text-slate-400 tracking-[0.1em] leading-none mb-1">Periode Hari Ini</p>
                        <p class="text-base font-black text-slate-800 tracking-tight">{{ now()->translatedFormat('d F Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            @php
                $stats = [
                    ['label' => 'Total Karyawan', 'value' => $total_karyawan, 'icon' => 'users', 'bg' => 'bg-blue-50', 'text' => 'text-blue-600'],
                    ['label' => 'Hadir Hari Ini', 'value' => $total_hadir, 'icon' => 'check', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
                    ['label' => 'Izin / Sakit', 'value' => $total_izin_sakit, 'icon' => 'file', 'bg' => 'bg-amber-50', 'text' => 'text-amber-600'],
                    ['label' => 'Pending Izin', 'value' => $total_pending, 'icon' => 'alert', 'bg' => 'bg-rose-50', 'text' => 'text-rose-600'],
                ];
            @endphp

            @foreach($stats as $stat)
            <div class="relative overflow-hidden bg-white/70 backdrop-blur-xl p-8 rounded-[3rem] border border-white shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 group">
                <div class="w-14 h-14 {{ $stat['bg'] }} {{ $stat['text'] }} rounded-[1.5rem] flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500 shadow-inner">
                    @if($stat['icon'] == 'users')
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                    @elseif($stat['icon'] == 'check')
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    @else
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    @endif
                </div>
                <p class="text-slate-400 text-[11px] font-black uppercase tracking-[0.15em] mb-1">{{ $stat['label'] }}</p>
                <h3 class="text-5xl font-black text-slate-800 tracking-tighter">{{ $stat['value'] }}</h3>
            </div>
            @endforeach
        </div>

        {{-- Aktivitas Presensi Terbaru --}}
        <div class="bg-white rounded-[3.5rem] shadow-2xl shadow-slate-200/60 border border-white overflow-hidden mb-12 animate-in fade-in zoom-in duration-1000">
            <div class="px-10 py-8 flex flex-col md:flex-row md:items-center justify-between border-b border-slate-50 gap-6 bg-gradient-to-r from-white to-slate-50/50">
                <div>
                    <h3 class="text-2xl font-black text-slate-900 tracking-tighter uppercase leading-none">Aktivitas Presensi</h3>
                    <p class="text-slate-400 text-sm font-medium mt-1">Monitoring kehadiran tim secara real-time</p>
                </div>
                <button type="button" onclick="openModalExport()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3.5 rounded-[1.5rem] text-xs font-black uppercase tracking-widest transition-all shadow-xl shadow-indigo-100 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Export Rekap
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-separate border-spacing-0">
                    <thead>
                        <tr class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="px-10 py-6 text-left bg-slate-50/30">Karyawan</th>
                            <th class="px-6 py-6 text-center bg-slate-50/30">Shift</th>
                            <th class="px-6 py-6 text-center bg-slate-50/30">Jam IN/OUT</th>
                            <th class="px-6 py-6 text-center bg-slate-50/30">Foto Dokumentasi</th>
                            <th class="px-10 py-6 text-right bg-slate-50/30">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($presensi_terbaru as $p)
                        <tr class="group hover:bg-indigo-50/30 transition-all duration-300">
                            <td class="px-10 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center font-black text-indigo-600 text-xs">
                                        {{ substr($p->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-black text-slate-800 text-sm leading-none">{{ $p->user->name }}</p>
                                        <p class="text-[9px] text-slate-400 font-bold uppercase mt-1 italic">
                                            @if($p->status == 'Hadir')
                                                <i class="fas fa-map-marker-alt mr-1 text-rose-500"></i> {{ Str::limit($p->lokasi_masuk ?? 'Lokasi tidak ada', 20) }}
                                            @else
                                                <i class="fas fa-info-circle mr-1 text-amber-500"></i> PENGAJUAN {{ strtoupper($p->status) }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6 text-center font-black text-[10px] text-slate-600 uppercase">
                                {{ $p->shift->nama_shift ?? ($p->user->shift->nama_shift ?? 'REGULAR') }}
                            </td>
                            <td class="px-6 py-6 text-center">
                                <div class="flex flex-col gap-1">
                                    <span class="text-[10px] font-mono font-black text-indigo-600">IN: {{ $p->jam_masuk ?? '--:--' }}</span>
                                    <span class="text-[10px] font-mono font-black text-rose-400">OUT: {{ $p->jam_pulang ?? '--:--' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                <div class="flex justify-center items-center gap-3">
                                    @if($p->status == 'Hadir')
                                        <div class="flex flex-col items-center">
                                            @if($p->foto_masuk)
                                                <img src="{{ asset('uploads/absensi/' . $p->foto_masuk) }}" class="foto-presensi">
                                                <span class="label-foto text-indigo-500">Masuk</span>
                                            @else
                                                <div class="w-[50px] h-[50px] bg-slate-100 rounded-xl flex items-center justify-center text-[10px] text-slate-300 font-black">N/A</div>
                                            @endif
                                        </div>
                                        <div class="flex flex-col items-center">
                                            @if($p->foto_pulang)
                                                <img src="{{ asset('uploads/absensi/' . $p->foto_pulang) }}" class="foto-presensi">
                                                <span class="label-foto text-rose-500">Pulang</span>
                                            @else
                                                <div class="w-[50px] h-[50px] bg-slate-100 rounded-xl flex items-center justify-center text-[10px] text-slate-300 font-black">-</div>
                                            @endif
                                        </div>
                                    @else
                                        {{-- LOGIKA LAMPIRAN IZIN/SAKIT --}}
                                        <div class="flex flex-col items-center">
                                            @php
                                                $nama_lampiran = $p->lampiran; 
                                                $path_izin = 'uploads/izin/' . $nama_lampiran;
                                            @endphp

                                            @if($nama_lampiran && file_exists(public_path($path_izin)))
                                                <a href="{{ asset($path_izin) }}" target="_blank">
                                                    <img src="{{ asset($path_izin) }}" class="foto-presensi border-amber-400">
                                                </a>
                                                <span class="label-foto text-amber-500 uppercase">Dokumen {{ $p->status }}</span>
                                            @else
                                                <div class="flex flex-col items-center opacity-40">
                                                    <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    <span class="text-[8px] font-black text-slate-400 mt-1 italic uppercase leading-none">Tidak Ada File</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-10 py-6 text-right">
                                <span class="px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest 
                                    {{ $p->status == 'Hadir' ? 'bg-emerald-100 text-emerald-600' : 
                                        ($p->status == 'Izin' ? 'bg-amber-100 text-amber-600' : 'bg-rose-100 text-rose-600') }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-300 italic text-xs uppercase font-bold">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- JADWAL MINGGUAN --}}
        <div class="bg-white rounded-[3.5rem] shadow-2xl shadow-slate-200/60 border border-white overflow-hidden animate-in fade-in slide-in-from-bottom duration-1000">
            <div class="px-10 py-8 border-b border-slate-50 bg-gradient-to-r from-white to-slate-50/50">
                <h3 class="text-2xl font-black text-slate-900 tracking-tighter uppercase leading-none">Jadwal Mingguan Tim</h3>
                <p class="text-slate-400 text-sm font-medium mt-1">Preview rotasi kerja periode 7 hari terpilih</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-separate border-spacing-0">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="px-10 py-6 text-left bg-slate-50/30 sticky left-0 z-20 backdrop-blur-md">Karyawan</th>
                            @for($i = 0; $i < 7; $i++)
                                @php 
                                    $date = $startOfWeek->copy()->addDays($i);
                                    $isToday = $date->isToday();
                                @endphp
                                <th class="px-4 py-6 text-center transition-all duration-300 {{ $isToday ? 'bg-indigo-50/50 border-x border-indigo-100 relative' : 'bg-slate-50/30' }}">
                                    @if($isToday)
                                        <div class="absolute bottom-0 left-0 w-full h-1 bg-indigo-500"></div>
                                    @endif
                                    <span class="block {{ $isToday ? 'text-indigo-600 scale-110' : 'text-slate-400' }} mb-1 transition-transform">{{ strtoupper($date->translatedFormat('D')) }}</span>
                                    <span class="text-slate-800 text-xs {{ $isToday ? 'font-black' : '' }}">{{ $date->format('d/m') }}</span>
                                </th>
                        @endfor
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-10 py-5 sticky left-0 bg-white/90 backdrop-blur-sm z-10 shadow-[10px_0_15px_rgba(0,0,0,0.02)]">
                                <span class="font-black text-slate-700 uppercase italic text-sm">{{ $user->name }}</span>
                            </td>
                            @for($i = 0; $i < 7; $i++)
                                @php 
                                    $dateStr = $startOfWeek->copy()->addDays($i)->format('Y-m-d');
                                    $jadwal = $existingJadwal->filter(function($item) use ($user, $dateStr) {
                                        return $item->user_id == $user->id && $item->tanggal == $dateStr;
                                    })->first();
                                @endphp
                                <td class="px-4 py-5 text-center">
                                    @if($jadwal)
                                        @php
                                            $statusJadwal = strtoupper($jadwal->status ?? '');
                                            $namaShift = $jadwal->nama_shift ? strtoupper($jadwal->nama_shift) : '';
                                            
                                            if ($statusJadwal === 'OFF') {
                                                $displayText = 'OFF';
                                                $badgeClass = 'bg-rose-50 text-rose-400 border-rose-100/50';
                                            } else {
                                                $displayText = $jadwal->nama_shift ?? 'MASUK';
                                                
                                                if (str_contains($namaShift, 'SORE')) {
                                                    $badgeClass = 'bg-orange-50 text-orange-600 border-orange-100/50';
                                                } elseif (str_contains($namaShift, 'MALAM')) {
                                                    $badgeClass = 'bg-indigo-50 text-indigo-600 border-indigo-100/50';
                                                } else {
                                                    $badgeClass = 'bg-emerald-50 text-emerald-600 border-emerald-100/50';
                                                }
                                            }
                                        @endphp

                                        <div class="flex flex-col items-center gap-1">
                                            <span class="px-3 py-1.5 {{ $badgeClass }} rounded-xl text-[9px] font-black uppercase border shadow-sm">
                                                {{ $displayText }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-[9px] font-bold text-slate-200 uppercase italic leading-none">Not Set</span>
                                    @endif
                                </td>
                            @endfor
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- MODAL EXPORT --}}
<div id="modalExport" class="fixed inset-0 z-[70] hidden overflow-y-auto p-4">
    <div class="flex items-center justify-center min-h-screen">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-md" onclick="closeModalExport()"></div>
        <div class="relative bg-white rounded-[3rem] shadow-2xl w-full max-w-lg p-10 border border-white animate-in zoom-in-95 duration-300">
            <h3 class="text-3xl font-black text-slate-900 mb-6 tracking-tighter uppercase italic">Cetak Laporan</h3>
            <form id="formExportPersonal" method="GET" target="_blank" class="space-y-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase text-slate-400 ml-1">Pilih Karyawan</label>
                    <select id="select_user" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-black text-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all" required>
                        <option value="">-- Pilih Nama --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <select name="bulan" class="bg-slate-50 border-none rounded-2xl px-6 py-4 font-black text-slate-700">
                        @for($m=1; $m<=12; $m++)
                            <option value="{{ $m }}" {{ date('m') == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                        @endfor
                    </select>
                    <select name="tahun" class="bg-slate-50 border-none rounded-2xl px-6 py-4 font-black text-slate-700">
                        @for($y=date('Y')-1; $y<=date('Y')+1; $y++)
                            <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-indigo-600 text-white py-5 rounded-3xl text-xs font-black uppercase tracking-widest shadow-xl shadow-indigo-100 active:scale-95 transition-all">Generate PDF</button>
                    <button type="button" onclick="closeModalExport()" class="bg-slate-100 text-slate-500 px-8 py-5 rounded-3xl text-xs font-black uppercase tracking-widest">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openModalExport() {
        document.getElementById('modalExport').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModalExport() {
        document.getElementById('modalExport').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    document.getElementById('select_user').addEventListener('change', function() {
        const form = document.getElementById('formExportPersonal');
        if(this.value) {
            form.action = "{{ url('/presensi/export-pdf-personal') }}/" + this.value;
        }
    });
</script>
@endpush