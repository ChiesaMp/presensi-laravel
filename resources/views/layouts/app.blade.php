<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        // 1. Ambil data konfigurasi - Sumber Utama Sinkronisasi
        $setting_kantor = DB::table('konfigurasi_lokasi')->first();
        $nama_kantor = $setting_kantor->nama_kantor ?? 'Absensi Kita';
        $logo_kantor = $setting_kantor->logo ?? null;
        
        // 2. Kunci Sinkronisasi: Anti-cache untuk gambar
        $versi = time(); 
    @endphp

    <title>{{ $nama_kantor }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,900&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-900">

    {{-- 1. TOP BAR MOBILE --}}
    <div class="lg:hidden bg-slate-900 text-white p-4 flex justify-between items-center shadow-lg sticky top-0 z-[60]">
        <div class="flex items-center gap-3">
            <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center overflow-hidden">
                @if($logo_kantor && file_exists(public_path('uploads/logos/' . $logo_kantor)))
                    <img src="{{ asset('uploads/logos/' . $logo_kantor) }}?v={{ $versi }}" class="w-full h-full object-cover">
                @else
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                @endif
            </div>
            <span class="font-black tracking-tighter uppercase text-[11px]">
                {{ $nama_kantor }}
            </span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="p-2 bg-red-500/10 text-red-500 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"></path></svg>
            </button>
        </form>
    </div>

    <div class="min-h-screen flex overflow-hidden">
        
        {{-- 2. SIDEBAR DESKTOP --}}
        <aside class="w-72 bg-slate-900 text-slate-300 flex-shrink-0 hidden lg:flex flex-col shadow-2xl z-50">
            <div class="p-8">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-600/30 overflow-hidden">
                        @if($logo_kantor && file_exists(public_path('uploads/logos/' . $logo_kantor)))
                            <img src="{{ asset('uploads/logos/' . $logo_kantor) }}?v={{ $versi }}" alt="Logo" class="w-full h-full object-cover">
                        @else
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @endif
                    </div>
                    <span class="text-xl font-black text-white tracking-tighter uppercase truncate">
                        {{ $nama_kantor }}
                    </span>
                </div>
            </div>

            <div class="px-6 mb-6">
                <div class="flex items-center gap-4 px-5 py-4 bg-slate-800/40 rounded-[2rem] border border-slate-700/50 backdrop-blur-sm">
                    <div class="relative">
                        @php
                            $is_admin = strcasecmp(Auth::user()->peran, 'admin') == 0;
                            
                            if ($is_admin && $logo_kantor && file_exists(public_path('uploads/logos/' . $logo_kantor))) {
                                $user_photo = asset('uploads/logos/' . $logo_kantor) . '?v=' . $versi;
                            } elseif (Auth::user()->foto && file_exists(public_path('uploads/profiles/' . Auth::user()->foto))) {
                                $user_photo = asset('uploads/profiles/' . Auth::user()->foto) . '?v=' . $versi;
                            } else {
                                $user_photo = 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=2563eb&color=fff';
                            }
                        @endphp

                        <img src="{{ $user_photo }}" 
                             class="w-11 h-11 rounded-2xl object-cover shadow-md border-2 border-slate-600">
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-slate-900 rounded-full"></div>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-black text-white truncate uppercase tracking-tight">{{ Auth::user()->name }}</p>
                        <p class="text-[9px] font-black text-blue-500 uppercase tracking-[0.15em] mt-0.5">
                            {{ $is_admin ? 'Administrator' : 'Karyawan' }}
                        </p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-4 space-y-1.5 overflow-y-auto custom-scrollbar">
                @if($is_admin)
                    @include('layouts.partials.sidebar-admin')
                @else
                    @include('layouts.partials.sidebar-karyawan')
                @endif
            </nav>

            <div class="p-6 border-t border-slate-800/50">
                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                    @csrf
                    <button type="button" onclick="confirmLogout()" class="flex items-center gap-4 px-6 py-4 w-full bg-red-500/5 text-red-500 rounded-2xl hover:bg-red-500 hover:text-white transition-all duration-300 font-black text-xs uppercase tracking-widest">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7"></path></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- 3. MAIN CONTENT AREA --}}
        <main class="flex-1 flex flex-col min-h-0 bg-slate-50 relative overflow-hidden">
            <div class="absolute -top-[10%] -right-[5%] w-96 h-96 bg-blue-500/5 rounded-full blur-[100px] pointer-events-none"></div>
            <div class="absolute -bottom-[10%] -left-[5%] w-96 h-96 bg-indigo-500/5 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="flex-1 overflow-y-auto p-4 lg:p-8 pt-6 relative z-10 pb-40">
                @yield('content')
                {{ $slot ?? '' }}
            </div>
        </main>
    </div>

    {{-- 4. FLOATING MOBILE NAVIGATION --}}
    @if(Auth::check() && in_array(strtolower(Auth::user()->peran), ['karyawan', 'staff', 'manager']))
    <div class="lg:hidden" style="position: fixed !important; bottom: 24px !important; left: 0; right: 0; z-index: 9999; padding: 0 24px; pointer-events: none;">
        <div class="max-w-md mx-auto bg-slate-900 shadow-[0_20px_50px_rgba(0,0,0,0.5)] border border-slate-700/50 rounded-[2.5rem] px-6 py-4" style="pointer-events: auto;">
            <div class="flex justify-around items-center">
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center flex-1 transition-all duration-300 {{ request()->routeIs('dashboard') ? 'text-blue-400' : 'text-slate-500' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="text-[10px] font-black mt-1 uppercase tracking-tighter">Home</span>
                </a>
                <a href="{{ route('izin.create') }}" class="flex flex-col items-center flex-1 transition-all duration-300 {{ request()->routeIs('izin.create') ? 'text-blue-400' : 'text-slate-500' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="text-[10px] font-black mt-1 uppercase tracking-tighter">Izin</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex flex-col items-center flex-1 transition-all duration-300 {{ request()->routeIs('profile.edit') ? 'text-blue-400' : 'text-slate-500' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span class="text-[10px] font-black mt-1 uppercase tracking-tighter">Profil</span>
                </a>
            </div>
        </div>
    </div>
    @endif

    {{-- SWEETALERT HANDLER --}}
    <script>
        // 1. Success Message
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '<span class="text-lg font-black uppercase tracking-tighter">Berhasil!</span>',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#ffffff',
                color: '#1e293b',
                borderRadius: '2rem',
                showClass: { popup: 'animate__animated animate__fadeInUp animate__faster' },
                hideClass: { popup: 'animate__animated animate__fadeOutDown animate__faster' }
            });
        @endif

        // 2. Error Message
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: '<span class="text-lg font-black uppercase tracking-tighter">Terjadi Kesalahan</span>',
                text: "{{ session('error') }}",
                confirmButtonColor: '#2563eb',
                borderRadius: '2rem'
            });
        @endif

        // 3. Logout Confirmation
        function confirmLogout() {
            Swal.fire({
                title: '<span class="text-lg font-black uppercase tracking-tighter">Keluar Aplikasi?</span>',
                text: "Anda harus login kembali untuk mengakses data.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#1e293b',
                confirmButtonText: 'YA, KELUAR',
                cancelButtonText: 'BATAL',
                borderRadius: '2rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            })
        }
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
        .swal2-popup { border-radius: 2.5rem !important; padding: 2rem !important; }
        .swal2-title { padding-top: 10px !important; }
    </style>
    
    @stack('scripts')
</body>
</html>