{{-- Sidebar khusus Admin --}}
<div class="space-y-1.5">
    <p class="px-4 text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] mb-4 mt-2">Main Menu</p>

    <a href="{{ route('dashboard') }}" 
       class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="font-bold text-sm tracking-tight">Dashboard</span>
    </a>

    <div class="pt-4 pb-2 border-t border-slate-800/50 mx-4 mt-4"></div>
    <p class="px-4 text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] mb-4">Administration</p>

    <a href="{{ route('karyawan.index') }}" 
       class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('karyawan.*') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        <span class="font-bold text-sm tracking-tight">Kelola Karyawan</span>
    </a>

    {{-- Menu Manajemen Shift --}}
    <a href="{{ route('shift.index') }}" 
       class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('shift.*') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="font-bold text-sm tracking-tight">Managemen Shift</span>
    </a>

    {{-- Menu Jadwal Mingguan (Baru) --}}
    <a href="{{ route('jadwal_shift.index') }}" 
       class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('jadwal_shift.*') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        <span class="font-bold text-sm tracking-tight">Jadwal Mingguan</span>
    </a>

    <a href="{{ route('holidays.index') }}" 
       class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('holidays.*') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
        <span class="font-bold text-sm tracking-tight">Kelola Hari Libur</span>
    </a>   

    <div class="pt-4 pb-2 border-t border-slate-800/50 mx-4 mt-4"></div>
    <p class="px-4 text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] mb-4">Approvals</p>

    <a href="{{ route('izin.index') }}" 
       class="flex items-center justify-between gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('izin.index') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
        <div class="flex items-center gap-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span class="font-bold text-sm tracking-tight">Persetujuan Izin</span>
        </div>
        @if(isset($pengajuan_izin_count) && $pengajuan_izin_count > 0)
            <span class="bg-red-500 text-white text-[10px] font-black px-2.5 py-1 rounded-lg shadow-lg shadow-red-500/20 animate-bounce">
                {{ $pengajuan_izin_count }}
            </span>
        @endif
    </a>

    <a href="{{ route('admin.pengajuan.index') }}" 
        class="flex items-center justify-between gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.pengajuan.*') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
        <div class="flex items-center gap-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            <span class="font-bold text-sm tracking-tight">Persetujuan Absen</span>
        </div>
        @if(isset($pengajuan_absen_count) && $pengajuan_absen_count > 0)
            <span class="bg-amber-500 text-white text-[10px] font-black px-2.5 py-1 rounded-lg shadow-lg shadow-amber-500/20">
                {{ $pengajuan_absen_count }}
            </span>
        @endif
    </a>

    <div class="pt-4 pb-2 border-t border-slate-800/50 mx-4 mt-4"></div>
    <p class="px-4 text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] mb-4">Setting</p>

    <a href="{{ route('konfigurasi.lokasi') }}" 
       class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('konfigurasi.lokasi') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="font-bold text-sm tracking-tight">Lokasi Kantor</span>
    </a>
    
    <a href="{{ route('admin.settings') }}" 
       class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.settings') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="font-bold text-sm tracking-tight">Pengaturan Kantor</span>
    </a>
</div>