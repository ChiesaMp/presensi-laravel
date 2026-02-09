<p class="px-4 text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] mb-4 mt-2">Main Menu</p>

<a href="{{ route('dashboard') }}" 
   class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
    <span class="font-bold text-sm tracking-tight">Dashboard</span>
</a>

<a href="{{ route('profile.edit') }}" 
   class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('profile.edit') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round"></path></svg>
    <span class="font-bold text-sm tracking-tight">Edit Profil</span>
</a>

<div class="pt-4 pb-2 border-t border-slate-800/50 mx-4 mt-4"></div>
<p class="px-4 text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] mb-4">Fitur Karyawan</p>

<a href="{{ route('izin.create') }}" 
   class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('izin.create') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/40' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
    <span class="font-bold text-sm tracking-tight">Ajukan Izin/Sakit</span>
</a>