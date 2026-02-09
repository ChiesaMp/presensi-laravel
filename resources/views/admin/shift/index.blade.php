@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    
    {{-- Notifikasi Sukses --}}
    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-500 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-emerald-100 animate-bounce">
        {{ session('success') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h1 class="text-4xl font-black text-slate-900 tracking-tighter italic uppercase leading-none">Manajemen Shift</h1>
            <div class="flex items-center gap-2 mt-2">
                <span class="w-8 h-[2px] bg-indigo-600"></span>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Konfigurasi jam operasional tim</p>
            </div>
        </div>
        
        <div class="flex gap-3">
            <button onclick="openShiftModal()" class="group flex items-center justify-center gap-3 bg-slate-900 hover:bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-2xl shadow-slate-200 transition-all active:scale-95">
                <svg class="w-4 h-4 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                Tambah Shift Baru
            </button>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="bg-white rounded-[3rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-10 py-6 text-[10px] font-black uppercase text-slate-400 tracking-widest">Nama Shift</th>
                        <th class="px-10 py-6 text-[10px] font-black uppercase text-slate-400 tracking-widest text-center">Jam Masuk</th>
                        <th class="px-10 py-6 text-[10px] font-black uppercase text-slate-400 tracking-widest text-center">Jam Pulang</th>
                        <th class="px-10 py-6 text-[10px] font-black uppercase text-slate-400 tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($all_shift as $s)
                    <tr class="group hover:bg-slate-50/80 transition-all duration-300">
                        <td class="px-10 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-2 h-2 rounded-full {{ $s->jam_masuk == '00:00' ? 'bg-rose-400 shadow-[0_0_10px_rgba(251,113,133,0.5)]' : 'bg-indigo-500 shadow-[0_0_10px_rgba(99,102,241,0.5)]' }}"></div>
                                <span class="text-sm font-black text-slate-700 uppercase italic tracking-tight group-hover:text-indigo-600 transition-colors">
                                    {{ $s->nama_shift }}
                                    @if($s->jam_masuk == '00:00')
                                        <span class="ml-2 px-2 py-0.5 bg-rose-50 text-rose-500 text-[8px] not-italic rounded-md border border-rose-100 uppercase">Off Jadwal</span>
                                    @endif
                                </span>
                            </div>
                        </td>
                        <td class="px-10 py-6 text-center">
                            @if($s->jam_masuk == '00:00')
                                <span class="text-[10px] font-black text-slate-300 uppercase italic tracking-widest">- LIBUR -</span>
                            @else
                                <span class="px-5 py-2.5 bg-white shadow-sm text-emerald-600 rounded-xl text-xs font-mono font-bold border border-emerald-100">
                                    {{ date('H:i', strtotime($s->jam_masuk)) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-10 py-6 text-center">
                            @if($s->jam_pulang == '00:00')
                                <span class="text-[10px] font-black text-slate-300 uppercase italic tracking-widest">- LIBUR -</span>
                            @else
                                <span class="px-5 py-2.5 bg-white shadow-sm text-rose-600 rounded-xl text-xs font-mono font-bold border border-rose-100">
                                    {{ date('H:i', strtotime($s->jam_pulang)) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-10 py-6 text-right">
                            <form action="{{ route('shift.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus shift {{ $s->nama_shift }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-3 text-slate-300 hover:text-white hover:bg-rose-500 rounded-xl transition-all duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-10 py-20 text-center">
                            <div class="flex flex-col items-center justify-center opacity-20">
                                <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-xs font-black uppercase tracking-[0.3em] italic">Belum ada data shift</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH SHIFT --}}
<div id="modalShift" class="fixed inset-0 z-[100] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 py-10">
        {{-- Overlay dengan penutup modal jika diklik --}}
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md transition-opacity" onclick="closeShiftModal()"></div>
        
        <div class="bg-white rounded-[2.5rem] p-8 md:p-12 shadow-2xl relative w-full max-w-md border border-slate-100 transform transition-all mx-auto">
            
            <div class="flex justify-between items-start mb-10">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 uppercase tracking-tighter italic leading-none">Konfigurasi</h3>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-2">Input jam operasional baru</p>
                </div>
                <button type="button" onclick="closeShiftModal()" class="p-2 text-slate-300 hover:text-slate-900 transition-colors bg-slate-50 hover:bg-slate-100 rounded-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            {{-- Pastikan @csrf tepat berada di bawah tag <form> --}}
            <form action="{{ route('shift.store') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-2 mb-2 block">Identitas Shift</label>
                        <input type="text" name="nama_shift" id="nama_shift" required placeholder="Misal: Shift Pagi" 
                            class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 text-xs font-bold focus:border-indigo-500 focus:bg-white focus:ring-0 transition-all">
                    </div>
                    
                    {{-- Switcher OFF/LIBUR --}}
                    <div class="p-4 bg-slate-50 rounded-3xl border border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-[9px] font-black uppercase text-slate-400">Tipe Operasional</p>
                            <p class="text-[11px] font-bold text-slate-600 italic">Jadikan Hari Libur/OFF</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="is_off" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div id="section_jam" class="grid grid-cols-2 gap-4 transition-all duration-300">
                        <div>
                            <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-2 mb-2 block">Jam Masuk</label>
                            <input type="time" name="jam_masuk" id="jam_masuk" required 
                                class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 text-xs font-bold focus:border-emerald-500 focus:bg-white focus:ring-0 transition-all">
                        </div>
                        <div>
                            <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-2 mb-2 block">Jam Pulang</label>
                            <input type="time" name="jam_pulang" id="jam_pulang" required 
                                class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 text-xs font-bold focus:border-rose-500 focus:bg-white focus:ring-0 transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-2 mt-10">
                    <button type="submit" class="w-full bg-indigo-600 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] text-white shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95">
                        Simpan Konfigurasi
                    </button>
                    <button type="button" onclick="closeShiftModal()" class="w-full py-3 font-black uppercase tracking-widest text-[9px] text-slate-400 hover:text-slate-600 transition-colors">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openShiftModal() { 
        document.getElementById('modalShift').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeShiftModal() { 
        document.getElementById('modalShift').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Logic Switcher OFF
    document.getElementById('is_off').addEventListener('change', function() {
        const jamMasuk = document.getElementById('jam_masuk');
        const jamPulang = document.getElementById('jam_pulang');
        const sectionJam = document.getElementById('section_jam');
        const namaShift = document.getElementById('nama_shift');

        if(this.checked) {
            jamMasuk.value = "00:00";
            jamPulang.value = "00:00";
            // Gunakan disabled agar user tidak bisa input saat mode OFF
            jamMasuk.style.pointerEvents = "none";
            jamPulang.style.pointerEvents = "none";
            namaShift.value = "OFF / LIBUR";
            sectionJam.style.opacity = "0.3";
            sectionJam.style.filter = "grayscale(1)";
        } else {
            jamMasuk.value = "";
            jamPulang.value = "";
            jamMasuk.style.pointerEvents = "auto";
            jamPulang.style.pointerEvents = "auto";
            namaShift.value = "";
            sectionJam.style.opacity = "1";
            sectionJam.style.filter = "grayscale(0)";
        }
    });
</script>
@endsection