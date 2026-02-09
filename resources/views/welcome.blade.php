<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Absensi Kita - Sistem Presensi Modern</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#0f172a] text-slate-300 overflow-x-hidden">

    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] bg-indigo-600/20 rounded-full blur-[120px]"></div>
    </div>

    <nav class="relative z-50 flex items-center justify-between px-8 py-6 max-w-7xl mx-auto">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-600/40">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-xl font-black text-white tracking-tighter uppercase">Absensi Kita</span>
        </div>
        <div>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-white bg-slate-800 px-6 py-3 rounded-2xl hover:bg-slate-700 transition-all border border-slate-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-white bg-blue-600 px-8 py-3 rounded-2xl shadow-lg shadow-blue-600/30 hover:bg-blue-500 transition-all">Masuk Akun</a>
                @endauth
            @endif
        </div>
    </nav>

    <section class="relative z-10 max-w-7xl mx-auto px-8 pt-20 pb-32 text-center lg:text-left flex flex-col lg:flex-row items-center">
        <div class="lg:w-1/2">
            <h1 class="text-6xl lg:text-7xl font-black text-white tracking-tighter leading-[0.9] mb-8">
                ABSENSI <span class="text-blue-500">DIGITAL</span> <br>TANPA RIBET.
            </h1>
            <p class="text-lg text-slate-400 max-w-xl mb-10 leading-relaxed mx-auto lg:mx-0">
                Pantau kehadiran karyawan secara real-time dengan validasi lokasi GPS dan foto selfie. Cepat, akurat, dan transparan.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                <a href="{{ route('login') }}" class="w-full sm:w-auto px-10 py-5 bg-blue-600 text-white rounded-[2rem] font-black uppercase tracking-widest text-sm shadow-2xl shadow-blue-500/40 hover:-translate-y-1 transition-all">
                    Mulai Sekarang
                </a>
                <a href="#fitur" class="w-full sm:w-auto px-10 py-5 bg-slate-800 text-white rounded-[2rem] font-black uppercase tracking-widest text-sm hover:bg-slate-700 transition-all">
                    Lihat Fitur
                </a>
            </div>
        </div>

        <div class="lg:w-1/2 mt-20 lg:mt-0 relative flex justify-center">
            <div class="relative w-80 h-80 bg-blue-600/30 rounded-[3rem] rotate-12 animate-pulse blur-2xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[340px] bg-slate-800/80 backdrop-blur-xl p-8 rounded-[2.5rem] border border-slate-700 shadow-2xl transform hover:rotate-0 transition-transform duration-700 cursor-pointer">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-500/20 text-emerald-500 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="3"></path></svg>
                        </div>
                        <span class="font-black text-white text-xs uppercase tracking-widest">Berhasil Absen</span>
                    </div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase">08:00 AM</span>
                </div>
                <div class="space-y-4">
                    <div class="h-3 w-full bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 w-[85%]"></div>
                    </div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest leading-none">Lokasi: Area Kantor (Radius 50m)</p>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="relative z-10 max-w-7xl mx-auto px-8 py-32 border-t border-slate-800/50">
        <div class="text-center mb-20">
            <h2 class="text-4xl font-black text-white tracking-tighter uppercase mb-4">Fitur Unggulan</h2>
            <p class="text-slate-500 uppercase font-bold tracking-[0.3em] text-xs">Everything you need for HR Management</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-10 bg-slate-800/30 border border-slate-800 rounded-[3rem] hover:border-blue-500/50 transition-all group">
                <div class="w-14 h-14 bg-blue-600/10 text-blue-500 rounded-2xl flex items-center justify-center mb-8 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <h3 class="text-xl font-black text-white mb-4 uppercase tracking-tight">Geofencing GPS</h3>
                <p class="text-slate-400 leading-relaxed">Membatasi area absensi hanya di koordinat kantor yang telah ditentukan untuk menghindari kecurangan.</p>
            </div>

            <div class="p-10 bg-slate-800/30 border border-slate-800 rounded-[3rem] hover:border-blue-500/50 transition-all group">
                <div class="w-14 h-14 bg-indigo-600/10 text-indigo-500 rounded-2xl flex items-center justify-center mb-8 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <h3 class="text-xl font-black text-white mb-4 uppercase tracking-tight">Selfie Verification</h3>
                <p class="text-slate-400 leading-relaxed">Verifikasi wajah secara real-time untuk memastikan kehadiran karyawan dilakukan oleh orang yang bersangkutan.</p>
            </div>

            <div class="p-10 bg-slate-800/30 border border-slate-800 rounded-[3rem] hover:border-blue-500/50 transition-all group">
                <div class="w-14 h-14 bg-purple-600/10 text-purple-500 rounded-2xl flex items-center justify-center mb-8 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-xl font-black text-white mb-4 uppercase tracking-tight">Export Laporan</h3>
                <p class="text-slate-400 leading-relaxed">Generate laporan absensi bulanan dalam format PDF atau Excel hanya dengan satu kali klik.</p>
            </div>
        </div>
    </section>

    <footer class="relative z-10 py-12 border-t border-slate-800/50 text-center">
        <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.5em]">&copy; 2026 Absensi Kita Team. All Rights Reserved.</p>
    </footer>

</body>
</html>