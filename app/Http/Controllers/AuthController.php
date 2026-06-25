<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('daftar');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:pengguna,email'],
            'password' => ['required', 'min:8'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        $path = $request->hasFile('foto_profil')
            ? $request->file('foto_profil')->store('foto_profil', 'public')
            : null;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'foto_profil' => $path,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'Selamat bergabung, ' . $user->name);
    }

    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'errors' => [
                        'email' => ['Email tidak ditemukan silahkan daftar']
                    ]
                ], 422);
            }
            return back()->withErrors(['email' => 'Email tidak ditemukan silahkan daftar'])->withInput();
        }

        if (!Auth::attempt($request->only('email', 'password'), true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'errors' => [
                        'password' => ['Kata sandi salah.']
                    ]
                ], 422);
            }
            return back()->withErrors(['password' => 'Kata sandi salah.'])->withInput();
        }

        $request->session()->regenerate();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect('/')->with('success', 'Selamat datang kembali!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:500'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        $user = Auth::user();

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $user->foto_profil = $request->file('foto_profil')->store('foto_profil', 'public');
        }

        $user->name = $request->name;
        $user->bio = $request->bio;
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}