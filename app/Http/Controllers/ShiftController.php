<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    // Menampilkan halaman daftar shift
    public function index()
    {
        $all_shift = Shift::orderBy('jam_masuk', 'asc')->get();
        return view('admin.shift.index', compact('all_shift'));
    }

    // Menyimpan data shift baru dari modal
    public function store(Request $request)
    {
        $request->validate([
            'nama_shift' => 'required|string|max:255',
            'jam_masuk'  => 'required',
            'jam_pulang' => 'required',
        ]);

        Shift::create([
            'nama_shift' => $request->nama_shift,
            'jam_masuk'  => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
        ]);

        return redirect()->back()->with('success', 'Shift berhasil dibuat!');
    }

    // Menghapus shift
    public function destroy($id)
    {
        $shift = Shift::findOrFail($id);
        $shift->delete();

        return redirect()->back()->with('success', 'Shift berhasil dihapus!');
    }
}