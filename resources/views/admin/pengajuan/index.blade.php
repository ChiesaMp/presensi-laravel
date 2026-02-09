@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    {{-- Header Section --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter">Persetujuan Absen Manual</h2>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kelola permohonan lupa absen atau dinas luar karyawan</p>
        </div>
        
        <div class="flex items-center gap-3">
            {{-- Counter --}}
            <div class="bg-white px-4 py-2 rounded-2xl border border-slate-100 shadow-sm">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Total Pengajuan</span>
                <span class="text-lg font-black text-indigo-600 leading-none">{{ $pengajuan->count() }}</span>
            </div>
            {{-- Counter Pending --}}
            <div class="bg-amber-50 px-4 py-2 rounded-2xl border border-amber-100 shadow-sm">
                <span class="text-[10px] font-black text-amber-600 uppercase tracking-widest block">Butuh Proses</span>
                <span class="text-lg font-black text-amber-600 leading-none">{{ $pengajuan->where('status', 'pending')->count() }}</span>
            </div>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('pesan'))
    <div class="mb-6 bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-3xl text-xs font-black uppercase tracking-widest flex items-center gap-3 shadow-sm animate-pulse">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
        {{ session('pesan') }}
    </div>
    @endif

    {{-- Table Container --}}
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-slate-400">Karyawan</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-slate-400">Detail Waktu</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-slate-400">Alasan</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-slate-400 text-center">Status</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-slate-400 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($pengajuan as $p)
                    <tr class="hover:bg-slate-50/30 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-black text-white shadow-lg shadow-indigo-200 uppercase">
                                    {{ substr($p->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-800 uppercase italic">{{ $p->user->name }}</p>
                                    <p class="px-2 py-0.5 inline-block bg-slate-100 rounded-md text-[8px] font-black text-slate-500 uppercase tracking-tighter">
                                        {{ str_replace('_', ' ', $p->jenis) }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-xs font-black text-slate-700">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</p>
                            <p class="text-[10px] font-bold text-indigo-500 italic">{{ substr($p->jam_masuk, 0, 5) }} - {{ substr($p->jam_pulang, 0, 5) }}</p>
                        </td>
                        <td class="px-8 py-6">
                            <div class="max-w-xs">
                                <p class="text-xs text-slate-600 italic leading-relaxed line-clamp-2 hover:line-clamp-none transition-all cursor-help" title="{{ $p->alasan }}">
                                    "{{ $p->alasan }}"
                                </p>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-3 py-1 rounded-full text-[8px] font-black uppercase tracking-widest
                                {{ $p->status == 'pending' ? 'bg-amber-100 text-amber-600' : '' }}
                                {{ $p->status == 'disetujui' ? 'bg-emerald-100 text-emerald-600' : '' }}
                                {{ $p->status == 'ditolak' ? 'bg-rose-100 text-rose-600' : '' }}">
                                {{ $p->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            @if($p->status == 'pending')
                            <div class="flex justify-center gap-2">
                                <form action="{{ route('admin.pengajuan.proses', $p->id) }}" method="POST" class="form-konfirmasi">
                                    @csrf
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="button" onclick="confirmAction(this, 'Setujui pengajuan ini?')" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase shadow-lg shadow-emerald-500/20 transition-all active:scale-95">Setujui</button>
                                </form>
                                <form action="{{ route('admin.pengajuan.proses', $p->id) }}" method="POST" class="form-konfirmasi">
                                    @csrf
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="button" onclick="confirmAction(this, 'Tolak pengajuan ini?')" class="bg-rose-500 hover:bg-rose-600 text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase shadow-lg shadow-rose-500/20 transition-all active:scale-95">Tolak</button>
                                </form>
                            </div>
                            @else
                            <div class="text-center opacity-30">
                                <svg class="w-5 h-5 text-slate-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="bg-slate-50 w-16 h-16 rounded-3xl flex items-center justify-center mx-auto mb-4 text-slate-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <p class="text-xs font-black text-slate-300 uppercase tracking-[0.2em]">Tidak ada pengajuan masuk</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Script Konfirmasi --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmAction(button, message) {
        Swal.fire({
            title: 'Konfirmasi',
            text: message,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#f43f5e',
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
            borderRadius: '2rem',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl font-black uppercase text-xs px-6 py-3',
                cancelButton: 'rounded-xl font-black uppercase text-xs px-6 py-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        });
    }
</script>
@endpush
@endsection