<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        return view('profil', [
            'user' => $user,
        ]);
    }

   
    public function updateNama(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->save();

        return back()->with('success', 'Nama berhasil diperbarui.');
    }

    
    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = Auth::user();

       
        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto_profil')->store('profil', 'public');

        $user->foto_profil = $path;
        $user->save();

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

  
    public function hapusFoto(Request $request)
    {
        $user = Auth::user();

        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->foto_profil = null;
        $user->save();

        return back()->with('success', 'Foto profil dihapus.');
    }

    
    public function updateTema(Request $request)
    {
        $request->validate([
            'tema_favorit' => 'required|string|in:basic,romantis,bunga,laut,senja,malam',
            'warna' => 'nullable|string|max:7',
        ]);

        $user = Auth::user();
        $user->tema_favorit = $request->tema_favorit;

        if ($request->filled('warna')) {
            $user->warna = $request->warna;
        }

        $user->save();

        return back()->with('success', 'Tema favorit berhasil diperbarui.');
    }

   
    public function updateBiometric(Request $request)
    {
        $user = Auth::user();

        $user->is_biometric_enabled = $request->has('enable_biometric') ? 1 : 0;
        $user->save();

        return back()->with('success', 'Pengaturan sidik jari berhasil diperbarui.');
    }

    public function hapusAkun(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah. Akun tidak dihapus.']);
        }

        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $userId = $user->id;

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        \App\Models\User::destroy($userId);

        return redirect('/')->with('success', 'Akun berhasil dihapus.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Berhasil keluar.');
    }
}
