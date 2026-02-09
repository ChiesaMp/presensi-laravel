<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-50">
        
        <div class="w-full sm:max-w-md mt-6 px-10 py-12 bg-white shadow-xl overflow-hidden sm:rounded-2xl border border-slate-100">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-extrabold text-blue-600">Absensi.id</h2>
                <p class="text-slate-500 mt-2">Buat akun untuk mulai mengelola kehadiran.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <label class="block font-semibold text-sm text-slate-700">Nama Lengkap</label>
                    <input id="name" class="block mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label class="block font-semibold text-sm text-slate-700">Email</label>
                    <input id="email" class="block mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label class="block font-semibold text-sm text-slate-700">Password</label>
                    <input id="password" class="block mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label class="block font-semibold text-sm text-slate-700">Konfirmasi Password</label>
                    <input id="password_confirmation" class="block mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="mt-8">
                    <button class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transition transform hover:-translate-y-0.5 active:scale-95">
                        DAFTAR SEKARANG
                    </button>
                </div>

                <div class="flex items-center justify-center mt-6">
                    <p class="text-sm text-slate-500">
                        Sudah punya akun? 
                        <a class="text-blue-600 font-bold hover:underline" href="{{ route('login') }}">
                            Log in di sini
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>