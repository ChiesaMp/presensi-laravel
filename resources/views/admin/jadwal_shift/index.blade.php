@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    
    {{-- Notifikasi Sukses --}}
    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-500 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-emerald-100 animate-in fade-in slide-in-from-top duration-500">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h1 class="text-4xl font-black text-slate-900 tracking-tighter italic uppercase leading-none">Kelola Jadwal</h1>
            <div class="flex items-center gap-2 mt-2">
                <span class="w-8 h-[2px] bg-indigo-600"></span>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Input rotasi kerja karyawan per periode</p>
            </div>
        </div>

        {{-- Filter Minggu --}}
        <form action="{{ route('jadwal_shift.index') }}" method="GET" class="flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center px-3 gap-2">
                <input type="date" name="start_date" value="{{ $startOfWeek->format('Y-m-d') }}" 
                    class="bg-transparent border-none text-xs font-black focus:ring-0 text-slate-700">
            </div>
            <button type="submit" class="bg-slate-900 text-white px-6 py-3 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-lg shadow-slate-200">
                Ganti Minggu
            </button>
        </form>
    </div>

    {{-- FORM INPUT JADWAL (Satu-satunya fokus di halaman ini) --}}
    <form action="{{ route('jadwal_shift.store') }}" method="POST">
        @csrf
        <div class="bg-white rounded-[3rem] shadow-[0_20px_50px_rgba(0,0,0,0.03)] border border-slate-100 overflow-hidden p-8 sm:p-10">
            
            <div class="mb-10 max-w-md">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2 mb-3 block italic">1. Pilih Personel</label>
                <select name="user_id" required class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-5 text-sm font-black text-slate-700 focus:border-indigo-500/20 focus:bg-white transition-all outline-none shadow-inner appearance-none">
                    <option value="">-- PILIH KARYAWAN --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2 mb-3 block italic">2. Tentukan Jadwal (7 Hari)</label>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-3">
                    <thead>
                        <tr>
                            <th class="px-6 py-2 text-[10px] font-black uppercase text-slate-400 tracking-widest">Hari</th>
                            <th class="px-6 py-2 text-[10px] font-black uppercase text-slate-400 tracking-widest text-center">Status</th>
                            <th class="px-6 py-2 text-[10px] font-black uppercase text-slate-400 tracking-widest">Shift Kerja</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 0; $i < 7; $i++)
                        @php $currentDate = $startOfWeek->copy()->addDays($i); @endphp
                        <tr class="group transition-all duration-300">
                            <td class="px-8 py-5 bg-slate-50/50 rounded-l-3xl border-y border-l border-slate-100 group-hover:bg-indigo-50/30 transition-colors">
                                <span class="block text-sm font-black text-slate-800 italic uppercase leading-tight">{{ $currentDate->translatedFormat('l') }}</span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $currentDate->format('d M Y') }}</span>
                            </td>

                            <td class="px-6 py-5 bg-slate-50/50 border-y border-slate-100 group-hover:bg-indigo-50/30 transition-colors">
                                <select name="jadwal[{{ $currentDate->format('Y-m-d') }}][status]" 
                                    class="status-select bg-white border-none rounded-xl text-[10px] font-black uppercase px-4 py-3 focus:ring-2 focus:ring-indigo-500 shadow-sm w-full cursor-pointer text-center">
                                    <option value="MASUK">MASUK</option>
                                    <option value="OFF">LIBUR (OFF)</option>
                                </select>
                            </td>

                            <td class="px-6 py-5 bg-slate-50/50 rounded-r-3xl border-y border-r border-slate-100 group-hover:bg-indigo-50/30 transition-colors">
                                <select name="jadwal[{{ $currentDate->format('Y-m-d') }}][shift_id]" 
                                    class="shift-select bg-white border-none rounded-xl text-[10px] font-black px-4 py-3 focus:ring-2 focus:ring-indigo-500 shadow-sm w-full cursor-pointer text-slate-600">
                                    @foreach($shifts as $s)
                                        <option value="{{ $s->id }}">{{ $s->nama_shift }} ({{ date('H:i', strtotime($s->jam_masuk)) }} - {{ date('H:i', strtotime($s->jam_pulang)) }})</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <div class="mt-10 flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-slate-900 text-white px-12 py-5 rounded-[2rem] font-black text-[11px] uppercase tracking-[0.2em] shadow-xl shadow-indigo-100 transition-all active:scale-95 group">
                    <span class="flex items-center gap-2">
                        Simpan & Konfirmasi Jadwal
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </span>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function toggleShift(select) {
            const row = select.closest('tr');
            const shiftSelect = row.querySelector('.shift-select');
            
            if (select.value === 'OFF') {
                shiftSelect.disabled = true;
                shiftSelect.style.opacity = '0.3';
                shiftSelect.style.pointerEvents = 'none';
                row.style.background = '#fcfcfc';
            } else {
                shiftSelect.disabled = false;
                shiftSelect.style.opacity = '1';
                shiftSelect.style.pointerEvents = 'auto';
                row.style.background = '';
            }
        }

        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', () => toggleShift(select));
            toggleShift(select);
        });
    });
</script>
@endsection