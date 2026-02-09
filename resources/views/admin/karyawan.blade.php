@extends('layouts.app')

@section('content')
{{-- Container Utama dengan Alpine.js --}}
<div x-data="{ 
    openModal: false, 
    editMode: false,
    actionUrl: '{{ route('karyawan.store') }}',
    formData: { name: '', email: '', peran: 'karyawan', shift_id: '' }, 
    
    openAddModal() {
        this.editMode = false;
        this.formData = { name: '', email: '', peran: 'karyawan', shift_id: '' };
        this.actionUrl = '{{ route('karyawan.store') }}';
        this.openModal = true;
    },
    
    openEditModal(user) {
        this.editMode = true;
        this.formData = { 
            name: user.name, 
            email: user.email, 
            peran: user.peran || 'karyawan',
            shift_id: user.shift_id || '' 
        };
        // Perbaikan: URL disesuaikan dengan Route Resource Laravel
        this.actionUrl = '/admin/karyawan/' + user.id; 
        this.openModal = true;
    }
}" class="p-6 sm:p-10 min-h-screen bg-[#f8fafc]">
    
    <div class="max-w-7xl mx-auto">
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
            <div class="animate-in fade-in slide-in-from-left duration-700">
                <h1 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">Kelola <span class="text-indigo-600">Karyawan</span></h1>
                <p class="text-slate-500 font-medium">Manajemen database, hak akses, dan penempatan shift tim.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <form action="{{ route('karyawan.index') }}" method="GET" class="relative group">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari nama atau email..." 
                           class="bg-white border-none rounded-2xl px-5 py-3 pr-12 text-sm focus:ring-2 focus:ring-indigo-500 shadow-sm w-64 transition-all group-hover:shadow-md">
                    <button type="submit" class="absolute right-4 top-3.5 text-slate-400 hover:text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>

                <button @click="openAddModal()" type="button" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-indigo-200 transition-all flex items-center gap-2 active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah
                </button>
            </div>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 x-transition:leave="transition ease-in duration-500"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform -translate-y-2"
                 class="mb-6 p-4 bg-emerald-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-emerald-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-white/50 hover:text-white text-xl">×</button>
            </div>
        @endif

        {{-- Table Card --}}
        <div class="bg-white rounded-[3rem] overflow-hidden border border-slate-100 shadow-xl shadow-slate-200/50">
            <div class="overflow-x-auto text-slate-600">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-50 bg-slate-50/50">
                            <th class="py-6 px-8">Profil Karyawan</th>
                            <th class="py-6 px-8">Shift Kerja</th>
                            <th class="py-6 px-8">Status Peran</th>
                            <th class="py-6 px-8 text-right">Opsi Pengaturan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($users as $user)
                        <tr class="group hover:bg-indigo-50/30 transition-all duration-300">
                            <td class="py-5 px-8">
                                <div class="flex items-center gap-4">
                                    <div class="relative w-12 h-12 shrink-0">
                                        @if($user->foto)
                                            <img src="{{ asset('uploads/profiles/' . $user->foto) }}" 
                                                 class="w-full h-full rounded-2xl object-cover shadow-md border border-slate-100 ring-2 ring-white group-hover:ring-indigo-200 transition-all">
                                        @else
                                            <div class="w-full h-full rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center font-black text-xs uppercase shadow-inner">
                                                {{ substr($user->name, 0, 2) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-black text-slate-800 text-base leading-none">{{ $user->name }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-1.5 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                            {{ $user->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="py-5 px-8">
                                @if($user->shift)
                                    <div class="flex flex-col">
                                        <span class="text-[11px] font-black text-indigo-600 uppercase italic">{{ $user->shift->nama_shift }}</span>
                                        <span class="text-[9px] font-bold text-slate-400 tracking-tighter">{{ date('H:i', strtotime($user->shift->jam_masuk)) }} - {{ date('H:i', strtotime($user->shift->jam_pulang)) }}</span>
                                    </div>
                                @else
                                    <span class="text-[10px] font-bold text-slate-300 uppercase italic">Belum Diatur</span>
                                @endif
                            </td>

                            <td class="py-5 px-8">
                                <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase border
                                    {{ $user->peran == 'admin' ? 'bg-rose-50 border-rose-100 text-rose-600' : 
                                       ($user->peran == 'manager' ? 'bg-amber-50 border-amber-100 text-amber-600' : 
                                       'bg-blue-50 border-blue-100 text-blue-600') }}">
                                    {{ $user->peran ?? 'Karyawan' }}
                                </span>
                            </td>
                            <td class="py-5 px-8 text-right">
                                <div class="flex justify-end gap-2">
                                    <button @click="openEditModal({{ json_encode($user) }})" 
                                            class="p-2.5 bg-white text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-xl shadow-sm border border-slate-100 transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </button>

                                    <form action="{{ route('karyawan.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus karyawan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-white text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl shadow-sm border border-slate-100 transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-20 text-center">
                                <p class="text-slate-400 font-bold italic uppercase tracking-widest text-xs text-center">Data tidak ditemukan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL --}}
    <div x-show="openModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" 
         style="display: none;" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100">
        
        <div @click.away="openModal = false" class="bg-white rounded-[2.5rem] shadow-2xl max-w-lg w-full overflow-hidden transition-all border border-white">
            <div class="px-8 pt-8 pb-10">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-2xl font-black text-slate-800 tracking-tight italic uppercase" x-text="editMode ? 'Edit Karyawan' : 'Tambah Karyawan'"></h3>
                        <p class="text-xs text-slate-400 font-medium">Lengkapi detail informasi anggota tim.</p>
                    </div>
                    <button @click="openModal = false" class="bg-slate-50 p-2 rounded-full text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                {{-- Tambah enctype untuk handling foto --}}
                <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Nama Lengkap</label>
                            <input type="text" name="name" x-model="formData.name" required class="w-full px-5 py-3 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-sm font-bold text-slate-700">
                        </div>

                        <div class="col-span-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Alamat Email</label>
                            <input type="email" name="email" x-model="formData.email" required class="w-full px-5 py-3 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-sm font-bold text-slate-700">
                        </div>

                        <div class="col-span-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Penempatan Shift</label>
                            <select name="shift_id" x-model="formData.shift_id" class="w-full px-5 py-3 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-sm font-bold text-slate-700">
                                <option value="">-- Pilih Shift --</option>
                                @foreach($shifts as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama_shift }} ({{ date('H:i', strtotime($s->jam_masuk)) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Peran</label>
                            <select name="peran" x-model="formData.peran" class="w-full px-5 py-3 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-sm font-bold text-slate-700">
                                <option value="karyawan">Karyawan</option>
                                <option value="staff">Staff</option>
                                <option value="manager">Manager</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Password</label>
                            <input type="password" name="password" :required="!editMode" placeholder="••••••••" class="w-full px-5 py-3 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-sm font-bold text-slate-700">
                        </div>
                        
                        {{-- Input Foto (Opsional) --}}
                        <div class="col-span-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Foto Profil (Opsional)</label>
                            <input type="file" name="foto" class="w-full px-5 py-3 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-sm font-bold text-slate-700">
                        </div>
                    </div>

                    <div class="pt-6 flex gap-3">
                        <button type="submit" class="flex-[2] px-6 py-4 bg-indigo-600 text-white font-black uppercase tracking-widest text-[11px] rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95" x-text="editMode ? 'Simpan Perubahan' : 'Daftarkan Karyawan'"></button>
                        <button type="button" @click="openModal = false" class="flex-1 px-6 py-4 bg-slate-100 text-slate-500 font-black uppercase tracking-widest text-[11px] rounded-2xl hover:bg-slate-200 transition-all">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection