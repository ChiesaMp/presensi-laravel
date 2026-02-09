@extends('layouts.app')

@section('content')
<div class="p-6 sm:p-10 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">Persetujuan Izin</h1>
                <p class="text-slate-500 font-medium">Kelola dan tinjau permohonan izin atau sakit dari karyawan.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-slate-100">
                    <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest block leading-none mb-1">Total Pending</span>
                    <span class="text-xl font-black text-indigo-600 leading-none">{{ $pengajuan_izin->count() }} Permohonan</span>
                </div>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="mb-8 p-4 bg-emerald-500 text-white rounded-[2rem] font-bold text-sm shadow-lg shadow-emerald-100 flex items-center justify-between">
                <div class="flex items-center gap-3 italic uppercase tracking-wider">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-white/50 hover:text-white text-xl">&times;</button>
            </div>
        @endif

        {{-- BAGIAN 1: KARTU PENGAJUAN (PENDING) --}}
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-2 h-8 bg-indigo-600 rounded-full"></div>
                <h2 class="text-xl font-black text-slate-800 uppercase tracking-tight italic">Menunggu Persetujuan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($pengajuan_izin as $izin)
                    <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-indigo-100/50 transition-all duration-500 group relative overflow-hidden">
                        {{-- Badge Tipe --}}
                        <div class="absolute top-0 right-0">
                            <span class="bg-slate-900 text-white px-6 py-2 rounded-bl-[1.5rem] text-[10px] font-black uppercase tracking-widest italic">
                                {{ $izin->tipe }}
                            </span>
                        </div>

                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-black text-lg shadow-lg shadow-indigo-200">
                                {{ substr($izin->user->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-black text-slate-800 leading-tight uppercase tracking-tight">{{ $izin->user->name }}</h3>
                                <p class="text-[10px] text-indigo-500 font-bold italic tracking-wide uppercase mt-1">{{ $izin->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <div class="space-y-4 mb-8">
                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Durasi Izin</p>
                                <div class="flex items-center gap-2 text-slate-700 font-bold text-xs">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    {{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d M') }} - {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d M Y') }}
                                </div>
                            </div>

                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Alasan</p>
                                <p class="text-sm text-slate-600 leading-relaxed font-medium italic italic leading-relaxed">"{{ $izin->alasan }}"</p>
                            </div>

                            @if($izin->lampiran)
                                <a href="{{ asset('uploads/izin/' . $izin->lampiran) }}" target="_blank" 
                                   class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002 2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    Lihat Lampiran
                                </a>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <form action="{{ route('izin.approve', $izin->id) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Setujui izin ini?')" 
                                        class="w-full bg-emerald-500 text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100">
                                    Setujui
                                </button>
                            </form>
                            <form action="{{ route('izin.reject', $izin->id) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Tolak izin ini?')" 
                                        class="w-full bg-white border border-slate-100 text-slate-400 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-rose-50 hover:text-rose-500 hover:border-rose-100 transition-all shadow-sm">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 bg-white rounded-[3rem] border border-dashed border-slate-200 flex flex-col items-center justify-center">
                        <div class="bg-slate-50 p-6 rounded-full mb-4">
                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <p class="text-slate-400 font-bold italic uppercase tracking-widest text-xs text-center">Bersih! Tidak ada pengajuan yang tertunda.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- BAGIAN 2: TABEL RIWAYAT --}}
        <div class="bg-white rounded-[3.5rem] p-10 border border-slate-100 shadow-sm overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-8 bg-slate-800 rounded-full"></div>
                    <h2 class="text-xl font-black text-slate-800 uppercase tracking-tight italic">Riwayat Keputusan</h2>
                </div>
                
                <form action="{{ route('izin.index') }}" method="GET" class="flex items-center gap-3 bg-slate-50 p-2 rounded-[1.5rem] border border-slate-100">
                    <select name="bulan" class="bg-transparent border-none text-[10px] font-black uppercase tracking-widest focus:ring-0 cursor-pointer">
                        @for($m=1; $m<=12; $m++)
                            <option value="{{ $m }}" {{ request('bulan', date('m')) == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                    <div class="w-px h-4 bg-slate-200"></div>
                    <select name="tahun" class="bg-transparent border-none text-[10px] font-black uppercase tracking-widest focus:ring-0 cursor-pointer">
                        @for($y=date('Y')-1; $y<=date('Y')+1; $y++)
                            <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="bg-indigo-600 text-white p-2.5 rounded-xl hover:bg-indigo-700 transition-all shadow-md shadow-indigo-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black border-b border-slate-50">
                            <th class="px-6 py-6">Karyawan</th>
                            <th class="px-6 py-6">Periode & Alasan</th>
                            <th class="px-6 py-6">Lampiran</th>
                            <th class="px-6 py-6">Status Akhir</th>
                            <th class="px-6 py-6 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($riwayat_izin ?? [] as $riwayat)
                            <tr class="group hover:bg-slate-50/50 transition-all">
                                <td class="px-6 py-5">
                                    <p class="font-bold text-slate-800 text-sm leading-none">{{ $riwayat->user->name }}</p>
                                    <p class="text-[9px] font-black text-indigo-500 uppercase tracking-tighter mt-1.5 italic">{{ $riwayat->tipe }}</p>
                                </td>
                                <td class="px-6 py-5">
                                    <p class="text-xs font-bold text-slate-600 mb-1">
                                        {{ \Carbon\Carbon::parse($riwayat->tanggal_mulai)->format('d/m/y') }} - {{ \Carbon\Carbon::parse($riwayat->tanggal_selesai)->format('d/m/y') }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 italic font-medium truncate max-w-[200px]">"{{ $riwayat->alasan }}"</p>
                                </td>
                                <td class="px-6 py-5">
                                    @if($riwayat->lampiran)
                                        <a href="{{ asset('uploads/izin/' . $riwayat->lampiran) }}" target="_blank" class="text-indigo-500 hover:text-indigo-700 transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002 2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        </a>
                                    @else
                                        <span class="text-slate-200 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5">
                                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border {{ $riwayat->status == 'Disetujui' ? 'bg-emerald-50 border-emerald-100 text-emerald-600' : 'bg-rose-50 border-rose-100 text-rose-600' }}">
                                        {{ $riwayat->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <form action="{{ route('izin.destroy', $riwayat->id) }}" method="POST" onsubmit="return confirm('Hapus data riwayat ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-slate-50 text-slate-300 hover:bg-rose-600 hover:text-white rounded-xl transition-all border border-slate-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16 text-center text-slate-400 text-xs italic font-bold uppercase tracking-[0.2em]">Belum ada data riwayat bulan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection