<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // 1. Ambil data User dengan relasi shift
        $query = User::with('shift')->where('peran', '!=', 'admin');

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->latest()->get();

        // 2. AMBIL DATA SHIFT (PENTING: Harus sebelum return)
        $shifts = Shift::all(); 

        // 3. RETURN VIEW (Hanya satu kali di akhir)
        return view('admin.karyawan', compact('users', 'shifts'));
    } 

    public function store(Request $request)
    {   
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'peran' => 'required',
            'shift_id' => 'nullable|exists:shifts,id' // Validasi shift
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'peran' => $request->peran,
            'shift_id' => $request->shift_id, // Simpan shift_id
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'peran' => 'required',
            'shift_id' => 'nullable|exists:shifts,id' // Validasi shift
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->peran = $request->peran;
        $user->shift_id = $request->shift_id; // Update shift_id

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Logika Foto
        if ($request->hasFile('foto')) {
            if ($user->foto && file_exists(public_path('uploads/profiles/' . $user->foto))) {
                unlink(public_path('uploads/profiles/' . $user->foto));
            }
            $file = $request->file('foto');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/profiles'), $nama_file);
            $user->foto = $nama_file;
        }

        $user->save();
        
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->foto && file_exists(public_path('uploads/profiles/' . $user->foto))) {
            unlink(public_path('uploads/profiles/' . $user->foto));
        }

        $user->delete();
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus!');
    }   
}