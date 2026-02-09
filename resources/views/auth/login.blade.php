<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Absensi Kita</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900&display=swap" rel="stylesheet" />
</head>
<body class="font-sans antialiased bg-[#0f172a] text-slate-300 min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[400px] h-[400px] bg-blue-600/10 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[400px] h-[400px] bg-indigo-600/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex w-14 h-14 bg-blue-600 rounded-2xl items-center justify-center shadow-lg shadow-blue-600/30 mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h1 class="text-3xl font-black text-white tracking-tighter uppercase">Selamat Datang</h1>
            <p class="text-slate-500 font-bold text-xs uppercase tracking-[0.2em] mt-2">Silakan masuk ke akun Anda</p>
        </div>

        <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700 p-8 rounded-[2.5rem] shadow-2xl">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-4">Alamat Email</label>
                    <input type="email" name="email" :value="old('email')" required autofocus 
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-6 py-4 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-600"
                        placeholder="nama@perusahaan.com">
                    @if ($errors->has('email'))
                        <p class="text-red-400 text-xs mt-2 ml-4 font-medium">{{ $errors->first('email') }}</p>
                    @endif
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-4">Kata Sandi</label>
                    <input type="password" name="password" required 
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-6 py-4 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-600"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between px-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-slate-700 bg-slate-900 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-xs font-bold text-slate-500 uppercase tracking-tighter">Ingat Saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-bold text-blue-500 hover:text-blue-400 transition-colors uppercase tracking-tighter">Lupa Sandi?</a>
                    @endif
                </div>

                <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-black uppercase tracking-[0.2em] py-4 rounded-2xl shadow-lg shadow-blue-600/30 transition-all hover:-translate-y-1 active:scale-95 text-xs">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-700/50">
                <div class="flex gap-4 p-4 bg-blue-500/5 rounded-2xl border border-blue-500/10">
                    <svg class="w-5 h-5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-[10px] font-bold text-slate-400 leading-relaxed tracking-tight uppercase">
                        Hanya untuk <span class="text-blue-400">karyawan terdaftar</span>. Jika belum memiliki akun, silakan hubungi <span class="text-white">Departemen IT</span>.
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="/" class="text-xs font-bold text-slate-500 hover:text-white transition-colors uppercase tracking-widest flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>