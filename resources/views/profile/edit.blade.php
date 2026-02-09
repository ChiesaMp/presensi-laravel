@extends('layouts.app')

@section('content')
<div class="w-full relative"> 
    <div class="max-w-3xl mx-auto">
        
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-900 tracking-tighter italic uppercase">Pengaturan Profil</h1>
            <p class="text-slate-500 text-sm font-medium mt-1">Kelola informasi akun dan keamanan Anda</p>
        </div>

        <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="relative z-30">
            @csrf
            @method('patch')

            {{-- Card Utama --}}
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-white p-6 md:p-10 mb-6">
                
                {{-- Bagian Foto Profil --}}
                <div class="flex flex-col items-center mb-10">
                    <div class="relative group">
                        <img id="preview" 
                             src="{{ $user->foto ? asset('uploads/profiles/'.$user->foto) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=6366f1&color=fff' }}" 
                             class="w-32 h-32 rounded-[2.5rem] object-cover ring-4 ring-slate-50 shadow-2xl transition-transform group-hover:scale-105">
                        
                        <label for="foto" class="absolute -bottom-2 -right-2 bg-indigo-600 text-white p-3 rounded-2xl cursor-pointer shadow-xl hover:bg-indigo-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" stroke-width="2"></path>
                                <circle cx="12" cy="13" r="3" stroke-width="2"></circle>
                            </svg>
                        </label>
                        <input type="file" name="foto" id="foto" class="hidden" onchange="previewImage(this)">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6">
                    {{-- Input Nama --}}
                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase text-slate-400 ml-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-black text-slate-700 focus:ring-4 focus:ring-indigo-500/10">
                    </div>

                    {{-- Input Email --}}
                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase text-slate-400 ml-1">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-black text-slate-700 focus:ring-4 focus:ring-indigo-500/10">
                    </div>

                    <hr class="border-slate-100 my-2">

                    {{-- Password Baru --}}
                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase text-rose-500 ml-1">Ganti Password (Opsional)</label>
                        <input type="password" name="password" 
                               class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-black text-slate-700 focus:ring-4 focus:ring-rose-500/10" placeholder="••••••••">
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase text-slate-400 ml-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" 
                               class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-black text-slate-700 focus:ring-4 focus:ring-indigo-500/10" placeholder="••••••••">
                    </div>
                </div>

                {{-- TOMBOL SIMPAN --}}
                <div class="mt-10 pb-4">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-3xl text-xs font-black uppercase tracking-widest shadow-xl shadow-indigo-200 active:scale-95 transition-all hover:bg-indigo-700">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </div>
        </form>
        
        {{-- Ruang Kosong Ekstra --}}
        <div class="h-40"></div>
    </div>
</div>
@endsection