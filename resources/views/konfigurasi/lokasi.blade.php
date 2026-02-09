@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Konfigurasi Lokasi Kantor</h1>
        <p class="text-slate-500 text-sm font-medium">Tentukan titik pusat koordinat dan radius maksimal absensi.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Panel Kiri: Form Input --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 p-8 border border-slate-100">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-indigo-500 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200">
                        <i class="fas fa-map-pin text-white"></i>
                    </div>
                    <h2 class="font-black text-slate-700 uppercase text-xs tracking-widest">Koordinat Presensi</h2>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-100 text-emerald-700 rounded-2xl text-xs font-bold border border-emerald-200 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('konfigurasi.update-lokasi') }}" method="POST">
                    @csrf
                    @php
                        $lok = explode(',', $config->lokasi_kantor ?? '-6.2000,106.8166');
                        $lat = trim($lok[0]);
                        $lng = trim($lok[1]);
                    @endphp
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Latitude</label>
                            <input class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-slate-600 font-mono" id="latitude" name="latitude" type="text" value="{{ $lat }}" readonly>
                        </div>
                        
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Longitude</label>
                            <input class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-slate-600 font-mono" id="longitude" name="longitude" type="text" value="{{ $lng }}" readonly>
                        </div>
                        
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Radius Jangkauan</label>
                            <div class="relative flex items-center">
                                <input class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 transition-all" id="radius" name="radius" type="number" value="{{ $config->radius ?? 100 }}">
                                <span class="absolute right-5 font-black text-[9px] text-slate-400 uppercase tracking-widest">Meter</span>
                            </div>
                            <p class="text-[9px] text-slate-400 mt-3 italic font-medium">
                                <i class="fas fa-info-circle me-1"></i> Geser pin pada peta untuk mengubah koordinat secara otomatis.
                            </p>
                        </div>

                        <div class="pt-4">
                            <button class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] shadow-lg shadow-slate-300 hover:bg-indigo-600 hover:-translate-y-1 transition-all duration-300" type="submit">
                                <i class="fas fa-save me-2"></i> Simpan Lokasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Panel Kanan: Peta --}}
        <div class="lg:col-span-8">
            <div class="bg-white p-3 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div id="map" class="z-10"></div>
            </div>
        </div>
    </div>
</div>

{{-- Leaflet CSS & JS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    #map { 
        height: 600px; 
        width: 100%; 
        border-radius: 2rem;
    }
    /* Memastikan Leaflet tidak tertutup sidebar */
    .leaflet-container { font-family: inherit; }
</style>

<script>
    // 1. Setup Data Awal
    var initialLat = {{ $lat }};
    var initialLng = {{ $lng }};
    var initialRadius = {{ $config->radius ?? 100 }};

    // 2. Inisialisasi Peta
    var map = L.map('map').setView([initialLat, initialLng], 18);

    // 3. Tambahkan Lapisan Peta
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // 4. Tambahkan Marker (Pin)
    var marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

    // 5. Tambahkan Lingkaran Radius
    var circle = L.circle([initialLat, initialLng], {
        color: '#6366f1',
        fillColor: '#818cf8',
        fillOpacity: 0.2,
        weight: 2,
        radius: initialRadius
    }).addTo(map);

    // 6. Fungsi Sinkronisasi
    function updateLokasi(lat, lng) {
        document.getElementById('latitude').value = lat.toFixed(7);
        document.getElementById('longitude').value = lng.toFixed(7);
        marker.setLatLng([lat, lng]);
        circle.setLatLng([lat, lng]);
    }

    marker.on('dragend', function(e) {
        var pos = marker.getLatLng();
        updateLokasi(pos.lat, pos.lng);
    });

    map.on('click', function(e) {
        updateLokasi(e.latlng.lat, e.latlng.lng);
    });

    document.getElementById('radius').addEventListener('input', function(e) {
        circle.setRadius(e.target.value);
    });

    // Fix peta tidak muncul utuh
    window.onload = function() {
        setTimeout(function(){ 
            map.invalidateSize();
        }, 500);
    }
</script>
@endsection