<x-app-layout>
    <div class="min-h-screen bg-[#fdfdff] py-12 px-4 font-sans selection:bg-indigo-100">
        <div class="max-w-xl mx-auto space-y-8">
            
            {{-- Tombol Kembali --}}
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-3 text-slate-400 hover:text-indigo-600 transition-all group">
                <div class="w-10 h-10 bg-white rounded-xl shadow-sm border border-slate-100 flex items-center justify-center group-hover:shadow-md group-hover:-translate-x-1 transition-all text-indigo-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </div>
                <span class="font-[800] text-[11px] uppercase tracking-[0.2em] italic">Kembali ke Dashboard</span>
            </a>

            {{-- Main Form Card --}}
            <div class="bg-white rounded-[3rem] shadow-[0_20px_50px_-15px_rgba(79,70,229,0.1)] border border-white overflow-hidden">
                {{-- Header Gradien Indigo-Violet --}}
                <div class="bg-gradient-to-br from-indigo-600 to-violet-700 p-10 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 blur-2xl"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-indigo-400/20 rounded-full -ml-12 -mb-12 blur-xl"></div>
                    
                    <div class="relative z-10 text-center sm:text-left">
                        <h2 class="text-2xl font-[900] uppercase tracking-tighter italic leading-none">Formulir Izin</h2>
                        <p class="text-indigo-100 text-[10px] font-bold uppercase tracking-[0.2em] mt-3 opacity-80">Pengajuan Ketidakhadiran Resmi</p>
                    </div>
                </div>

                <form action="{{ route('izin.store') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-8">
                    @csrf
                    
                    <div class="group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2 group-focus-within:text-indigo-600 transition-colors">Jenis Keperluan</label>
                        <select name="status" class="w-full bg-slate-50 border-2 border-slate-50 rounded-[1.5rem] py-4 px-6 focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-600 focus:bg-white font-bold text-slate-700 transition-all outline-none appearance-none cursor-pointer">
                            <option value="Izin">Izin (Urusan Penting)</option>
                            <option value="Sakit">Sakit (Butuh Istirahat)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <div class="group">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2 group-focus-within:text-indigo-600 transition-colors">Mulai</label>
                            <input type="date" name="tgl_mulai" value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-[1.5rem] py-4 px-6 focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-600 focus:bg-white font-bold text-slate-700 transition-all outline-none">
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2 group-focus-within:text-indigo-600 transition-colors">Sampai</label>
                            <input type="date" name="tgl_selesai" value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-[1.5rem] py-4 px-6 focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-600 focus:bg-white font-bold text-slate-700 transition-all outline-none">
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2 group-focus-within:text-indigo-600 transition-colors">Bukti (Foto/PDF)</label>
                        <div class="relative">
                            <input type="file" name="bukti_izin" class="w-full bg-slate-50 border-2 border-dashed border-slate-200 rounded-[1.5rem] py-4 px-6 text-[10px] font-black text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-indigo-600 file:text-white hover:file:bg-slate-900 transition-all cursor-pointer">
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2 group-focus-within:text-indigo-600 transition-colors">Alasan Singkat</label>
                        <textarea name="keterangan" rows="3" placeholder="Tulis alasan Anda di sini..." class="w-full bg-slate-50 border-2 border-slate-50 rounded-[1.5rem] py-4 px-6 focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-600 focus:bg-white font-bold text-slate-700 transition-all outline-none placeholder:text-slate-300 resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-violet-700 hover:shadow-indigo-200 text-white py-6 rounded-[2rem] shadow-xl shadow-indigo-100 transition-all active:scale-[0.98] group">
                        <span class="text-sm font-[900] uppercase tracking-[0.2em] block group-hover:scale-105 transition-transform">Kirim Pengajuan</span>
                    </button>
                </form>
            </div>

            {{-- RIWAYAT PENGAJUAN --}}
            <div class="pt-4 pb-12">
                <div class="flex items-center justify-between mb-6 px-4">
                    <h4 class="text-[11px] font-[900] text-slate-900 uppercase tracking-[0.2em] italic">Riwayat Pengajuan</h4>
                    <span class="w-12 h-[1px] bg-slate-200 flex-1 mx-4"></span>
                </div>

                <div class="space-y-4">
                    @forelse($riwayat_saya as $row)
                        <div class="bg-white p-6 rounded-[2.5rem] border border-white shadow-sm hover:shadow-md transition-all group">
                            <div class="flex items-start justify-between">
                                <div class="flex items-start gap-4">
                                    {{-- Warna Ikon Dinamis --}}
                                    @php
                                        $bgColor = $row->tipe == 'Sakit' ? 'bg-rose-50 text-rose-500' : 'bg-indigo-50 text-indigo-600';
                                    @endphp
                                    <div class="w-12 h-12 rounded-[1.2rem] flex items-center justify-center font-black text-[10px] uppercase {{ $bgColor }}">
                                        {{ substr($row->tipe, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1.5">{{ $row->tipe }}</p>
                                        <p class="font-black text-slate-900 text-xs italic">
                                            {{ \Carbon\Carbon::parse($row->tanggal_mulai)->format('d M') }} - {{ \Carbon\Carbon::parse($row->tanggal_selesai)->format('d M Y') }}
                                        </p>
                                        <p class="text-[10px] text-slate-500 font-medium mt-1">"{{ $row->alasan }}"</p>
                                        
                                        @if($row->lampiran)
                                            <div class="mt-4 group/img relative inline-block">
                                                <img src="{{ asset('uploads/izin/' . $row->lampiran) }}" 
                                                     class="w-24 h-24 object-cover rounded-2xl border-2 border-slate-50 shadow-sm transition-transform group-hover/img:scale-105"
                                                     onerror="this.onerror=null;this.src='https://placehold.co/100x100?text=No+Image';">
                                                <a href="{{ asset('uploads/izin/' . $row->lampiran) }}" target="_blank" class="absolute inset-0 flex items-center justify-center bg-indigo-900/20 opacity-0 group-hover/img:opacity-100 rounded-2xl transition-opacity">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="text-right flex flex-col items-end gap-3">
                                    @if($row->status == 'Pending')
                                        <span class="px-3 py-1 rounded-xl text-[8px] font-black bg-amber-50 text-amber-600 uppercase tracking-tighter border border-amber-100/50">Menunggu</span>
                                        <form action="{{ route('izin.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-[8px] font-black text-rose-400 hover:text-rose-600 uppercase tracking-widest transition-colors underline decoration-2 underline-offset-4">Batal</button>
                                        </form>
                                    @elseif($row->status == 'Disetujui')
                                        <span class="px-3 py-1 rounded-xl text-[8px] font-black bg-emerald-50 text-emerald-600 uppercase tracking-tighter border border-emerald-100/50">Disetujui</span>
                                    @else
                                        <span class="px-3 py-1 rounded-xl text-[8px] font-black bg-rose-50 text-rose-600 uppercase tracking-tighter border border-rose-100/50">Ditolak</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-slate-50 border-2 border-dashed border-slate-200 p-10 rounded-[2.5rem] text-center">
                            <p class="text-[10px] font-[800] text-slate-400 uppercase tracking-[0.2em] italic">Belum ada riwayat pengajuan</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>