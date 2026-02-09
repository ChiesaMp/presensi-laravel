@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-slate-100">
        <h3 class="text-xl font-black text-slate-900 uppercase italic mb-6">Kelola Hari Libur</h3>
        
        {{-- Form Tambah --}}
        <form action="{{ route('holidays.store') }}" method="POST" class="grid md:grid-cols-3 gap-4 bg-slate-50 p-6 rounded-3xl mb-8">
            @csrf
            <div>
                <label class="text-[10px] font-black uppercase text-slate-400 ml-2">Tanggal</label>
                <input type="date" name="tanggal" required class="w-full mt-1 bg-white border-2 border-slate-100 rounded-2xl p-3 text-sm font-bold focus:border-indigo-500 outline-none">
            </div>
            <div>
                <label class="text-[10px] font-black uppercase text-slate-400 ml-2">Keterangan</label>
                <input type="text" name="keterangan" placeholder="Contoh: Idul Fitri" required class="w-full mt-1 bg-white border-2 border-slate-100 rounded-2xl p-3 text-sm font-bold focus:border-indigo-500 outline-none">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white h-[46px] rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-lg shadow-indigo-200">
                    Tambah Libur
                </button>
            </div>
        </form>

        {{-- Tabel Data --}}
        <div class="overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="text-left border-b border-slate-100">
                        <th class="pb-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Tanggal</th>
                        <th class="pb-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Keterangan</th>
                        <th class="pb-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($holidays as $h)
                    <tr class="group">
                        <td class="py-4 text-sm font-bold text-slate-700">
                            {{ \Carbon\Carbon::parse($h->tanggal)->isoFormat('DD MMM YYYY') }}
                        </td>
                        <td class="py-4 text-sm font-medium text-slate-500 italic">
                            {{ $h->keterangan }}
                        </td>
                        <td class="py-4 text-right">
                            <form action="{{ route('holidays.destroy', $h->id) }}" method="POST" onsubmit="return confirm('Hapus hari libur ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 font-black text-[10px] uppercase tracking-tighter">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-10 text-center text-slate-400 text-xs italic font-medium">Belum ada data hari libur.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection