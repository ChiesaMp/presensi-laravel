@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 pb-10">
    {{-- Tombol Kembali --}}
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('dashboard') }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-2xl shadow-sm text-slate-600 hover:text-indigo-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h2 class="text-2xl font-black text-slate-800 uppercase italic tracking-tighter">Form Pengajuan Manual</h2>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Input data absensi jika kamera/GPS bermasalah</p>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-slate-100">
        <form action="{{ route('pengajuan-absen.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Pesan Error dari Session --}}
            @if(session('pesan_error'))
                <div class="bg-rose-50 text-rose-600 p-4 rounded-2xl text-[10px] font-black uppercase border border-rose-100 mb-4 tracking-widest text-center animate-pulse">
                    {{ session('pesan_error') }}
                </div>
            @endif

            <div class="grid md:grid-cols-2 gap-6">
                {{-- Jenis --}}
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Kategori</label>
                    <select name="jenis" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 transition-all cursor-pointer shadow-sm">
                        <option value="kendala_teknis">Kamera / GPS Error</option>
                        <option value="lupa_absen">Lupa Absen</option>
                        <option value="dinas_luar">Dinas Luar</option>
                    </select>
                </div>

                {{-- Tanggal --}}
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Tanggal Absen</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 shadow-sm transition-all">
                </div>

                {{-- Jam Masuk --}}
                <div class="col-span-1">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Jam Masuk</label>
                    <input type="time" name="jam_masuk" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-4 text-sm font-bold text-slate-700 shadow-sm focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                {{-- Jam Pulang --}}
                <div class="col-span-1">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Jam Pulang</label>
                    <input type="time" name="jam_pulang" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-4 text-sm font-bold text-slate-700 shadow-sm focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                {{-- Alasan (FIXED VISUAL DENGAN INLINE STYLE) --}}
                <div class="col-span-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Alasan Detail</label>
                    <textarea 
                        name="alasan" 
                        placeholder="Jelaskan alasan pengajuan Anda..." 
                        style="min-height: 160px !important; display: block !important;"
                        class="w-full bg-slate-50 border-none rounded-[2rem] px-6 py-5 text-sm font-bold text-slate-700 shadow-sm focus:ring-2 focus:ring-indigo-500 transition-all leading-relaxed resize-none"
                    ></textarea>
                    @error('alasan') <p class="text-[10px] text-rose-500 font-bold mt-2 ml-2 italic text-rose-400 uppercase tracking-widest">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white h-16 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg shadow-indigo-200 transition-all active:scale-95 flex items-center justify-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                Kirim Pengajuan
            </button>
        </form>
    </div>
</div>

{{-- --- SCRIPT UNTUK NOTIFIKASI SUCCESS --- --}}
@if(session('pesan'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: 'success',
        title: 'BERHASIL TERKIRIM',
        text: "{{ session('pesan') }}",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        customClass: {
            popup: 'rounded-[2rem] border-none shadow-2xl',
            title: 'text-xl font-black italic text-slate-800 uppercase tracking-tighter',
            htmlContainer: 'text-xs font-bold text-slate-500 uppercase tracking-widest'
        }
    });
</script>
@endif
@endsection