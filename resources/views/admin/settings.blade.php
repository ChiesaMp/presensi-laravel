@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4">
    {{-- Ambil data terbaru langsung dari tabel konfigurasi_lokasi --}}
    @php
        $setting = DB::table('konfigurasi_lokasi')->first();
        
        $lat_val = $setting->latitude ?? '';
        $lon_val = $setting->longitude ?? '';

        if(empty($lat_val) && !empty($setting->lokasi_kantor)) {
            $lokasi = explode(',', $setting->lokasi_kantor);
            $lat_val = trim($lokasi[0] ?? '');
            $lon_val = trim($lokasi[1] ?? '');
        }

        // Nilai Default jika kosong
        $lat_val = $lat_val ?: '-6.200000'; 
        $lon_val = $lon_val ?: '106.816666';
        
        $logo_terbaru = $setting->logo ?? null;
    @endphp

    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">
            Pengaturan {{ $setting->nama_kantor ?? 'Kantor' }}
        </h1>
        <p class="text-slate-500 text-sm font-medium">Kelola informasi dasar instansi dan parameter jarak presensi.</p>
    </div>

    {{-- Error handling minimalis untuk validasi field --}}
    @if($errors->any())
        <div class="mb-6 p-5 bg-red-50 border border-red-100 text-red-700 rounded-[2rem] shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <i class="fas fa-exclamation-triangle text-sm"></i>
                <span class="font-black text-xs uppercase tracking-widest">Kesalahan Input:</span>
            </div>
            <ul class="list-disc pl-10 text-[10px] font-bold uppercase tracking-tight opacity-80">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 p-10 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-bl-[5rem] -z-0"></div>

        {{-- Menambahkan id="formSetting" untuk trigger JavaScript --}}
        <form id="formSetting" action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="relative z-10">
            @csrf
            
            <input type="hidden" name="latitude" value="{{ $lat_val }}">
            <input type="hidden" name="longitude" value="{{ $lon_val }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- Nama Kantor --}}
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Nama Instansi / Perusahaan</label>
                    <input type="text" name="nama_kantor" value="{{ $setting->nama_kantor ?? '' }}" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-700 shadow-inner" placeholder="Masukkan nama kantor..." required>
                </div>

                {{-- Tampilan Koordinat --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 p-6 bg-indigo-50/50 rounded-[2rem] border border-indigo-100/50 backdrop-blur-sm">
                    <div class="md:col-span-2 flex items-center justify-between mb-2">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.2em]">Koordinat Lokasi Saat Ini</span>
                            <span class="text-[9px] text-indigo-400 font-medium italic">* Nilai ini akan dikirim ke database</span>
                        </div>
                        <a href="{{ route('konfigurasi.lokasi') }}" class="text-[10px] font-black text-white bg-blue-600 px-4 py-2 rounded-full uppercase tracking-widest hover:bg-blue-700 transition-all shadow-md">
                            <i class="fas fa-map-marked-alt me-1"></i> Ubah via Peta
                        </a>
                    </div>
                    
                    <div class="bg-white/80 p-4 rounded-2xl shadow-sm border border-indigo-50">
                        <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Latitude</label>
                        <p class="font-bold text-slate-700 font-mono text-sm tracking-tighter">{{ $lat_val }}</p>
                    </div>

                    <div class="bg-white/80 p-4 rounded-2xl shadow-sm border border-indigo-50">
                        <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Longitude</label>
                        <p class="font-bold text-slate-700 font-mono text-sm tracking-tighter">{{ $lon_val }}</p>
                    </div>
                </div>

                {{-- Radius --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Radius Absensi</label>
                    <div class="relative group">
                        <input type="number" name="radius" value="{{ $setting->radius ?? '50' }}" 
                            class="w-full bg-slate-50 border-none rounded-2xl pl-6 pr-20 py-4 focus:ring-2 focus:ring-blue-500 font-black text-slate-700 shadow-inner transition-all" required>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-6 pointer-events-none">
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Meter</span>
                        </div>
                    </div>
                </div>

                {{-- Logo Kantor --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Logo Kantor</label>
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 bg-white rounded-2xl border-2 border-dashed border-slate-200 shadow-sm flex-shrink-0 flex items-center justify-center overflow-hidden p-1">
                            @if($logo_terbaru && file_exists(public_path('uploads/logos/' . $logo_terbaru)))
                                <img src="{{ asset('uploads/logos/' . $logo_terbaru) }}?v={{ time() }}" class="w-full h-full object-contain" alt="Logo">
                            @else
                                <i class="fas fa-image text-slate-300 text-xl"></i>
                            @endif
                        </div>

                        <div class="flex-1">
                            <input type="file" name="logo" class="w-full text-[10px] text-slate-500 font-bold
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-xl file:border-0
                                file:text-[9px] file:font-black
                                file:bg-slate-900 file:text-white
                                hover:file:bg-blue-600 cursor-pointer transition-all">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-slate-50 flex justify-end">
                {{-- Mengubah type="submit" menjadi type="button" agar memicu JavaScript SweetAlert --}}
                <button type="button" onclick="confirmSaveSetting()" class="group flex items-center gap-3 px-10 py-4 bg-slate-900 text-white rounded-2xl font-black uppercase tracking-[0.15em] text-[10px] shadow-xl hover:bg-blue-600 hover:-translate-y-1 transition-all duration-300">
                    <span>Simpan Perubahan</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function confirmSaveSetting() {
        Swal.fire({
            title: '<span class="text-lg font-black uppercase tracking-tighter">Simpan Perubahan?</span>',
            text: "Data konfigurasi lokasi dan instansi akan diperbarui.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1e293b', // Slate 900
            cancelButtonColor: '#ef4444', // Red 500
            confirmButtonText: 'YA, UPDATE DATA',
            cancelButtonText: 'BATAL',
            borderRadius: '2rem',
            background: '#ffffff',
            showClass: { popup: 'animate__animated animate__zoomIn animate__faster' },
            hideClass: { popup: 'animate__animated animate__zoomOut animate__faster' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formSetting').submit();
            }
        })
    }
</script>
@endpush
@endsection