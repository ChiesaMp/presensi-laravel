<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan form profil.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [ // Pastikan nama file view sesuai (tadi kita buat profile.index)
            'user' => $request->user(),
        ]);
    }

    /**
     * Update informasi profil, foto, dan password.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        
        // 1. Update data teks secara manual satu per satu
        $user->name = $request->name;
        $user->email = $request->email;

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // 2. Logika Upload Foto Profil
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            
            if ($file->isValid()) {
                $tujuan_upload = public_path('uploads/profiles');
                
                if (!File::isDirectory($tujuan_upload)) {
                    File::makeDirectory($tujuan_upload, 0777, true, true);
                }

                // Hapus foto lama jika ada
                if ($user->foto && File::exists($tujuan_upload . '/' . $user->foto)) {
                    File::delete($tujuan_upload . '/' . $user->foto);
                }

                $nama_foto = time() . "_" . $user->id . "." . $file->getClientOriginalExtension();
                
                // GUNAKAN CARA MANUAL: Ambil isi file, lalu tulis ke folder tujuan
                // Ini lebih aman daripada move() di beberapa versi XAMPP
                $path = $tujuan_upload . '/' . $nama_foto;
                file_put_contents($path, file_get_contents($file->getRealPath()));
                
                $user->foto = $nama_foto;

                // TRIK PAMUNGKAS: Paksa Laravel melupakan file .tmp ini
                // Kita hapus referensi file dari objek Request sekarang juga
                $request->files->remove('foto');
            }
        }

        // 3. Logika Ganti Password
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Gunakan Redirect::to atau route tanpa memicu back() yang membawa input lama
        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui!');
    }


    /**
     * Hapus akun pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Hapus foto profil fisik sebelum user dihapus
        if ($user->foto && File::exists(public_path('uploads/profiles/' . $user->foto))) {
            File::delete(public_path('uploads/profiles/' . $user->foto));
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}