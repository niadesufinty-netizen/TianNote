<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NoteController;
use App\Models\Note;

Route::get('/', function () {
    $catatan = collect();
    $totalCatatan = 0;
    $catatanBulanIni = 0;
    $temaFavorit = '-';

    if (Auth::check()) {
        try {
            $user = Auth::user();
            $catatan = Note::where('user_id', $user->id)
                ->latest('updated_at')
                ->take(6)
                ->get();

            $totalCatatan = Note::where('user_id', $user->id)->count();
            $catatanBulanIni = Note::where('user_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();
            $temaFavorit = $user->tema_favorit ?? '-';
        } catch (\Exception $e) {
            \Log::error('Error loading dashboard: ' . $e->getMessage());
        }
    }

    return view('beranda', compact('catatan', 'totalCatatan', 'catatanBulanIni', 'temaFavorit'));
})->name('beranda'); 
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/daftar', [AuthController::class, 'showRegisterForm'])->name('daftar');
Route::post('/daftar', [AuthController::class, 'register'])->name('daftar.store');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/info', function () {
    return view('info');
})->name('info');

Route::middleware('auth')->group(function () {

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::put('/profil/nama', [ProfilController::class, 'updateNama'])->name('profil.nama');
    Route::post('/profil/foto', [ProfilController::class, 'updateFoto'])->name('profil.foto');
    Route::delete('/profil/foto', [ProfilController::class, 'hapusFoto'])->name('profil.foto.hapus');
    Route::put('/profil/tema', [ProfilController::class, 'updateTema'])->name('profil.tema');
    
    Route::delete('/profil/hapus', [ProfilController::class, 'hapusAkun'])->name('profil.hapus');
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/riwayat', [NoteController::class, 'index'])->name('riwayat');
    Route::get('/catatan/baru', [NoteController::class, 'create'])->name('catatan.create');
    Route::get('/catatan/{id}', [NoteController::class, 'show'])->name('catatan.show');
    Route::get('/catatan', [NoteController::class, 'index'])->name('catatan.index');
    Route::post('/catatan', [NoteController::class, 'store'])->name('catatan.store');
    Route::put('/catatan/{id}', [NoteController::class, 'update'])->name('catatan.update');
    Route::delete('/catatan/{id}', [NoteController::class, 'destroy'])->name('catatan.destroy');
});
Route::post('/catatan/{id}/pin', [NoteController::class, 'pin'])->name('notes.pin');
Route::post('/catatan/upload-foto', [NoteController::class, 'uploadImage'])
    ->name('catatan.upload');
 
 Route::post('/catatan/{note}/pin', [NoteController::class, 'pin'])->name('notes.pin');
Route::post('/catatan/{note}/archive', [NoteController::class, 'archive'])->name('notes.archive');
Route::post('/catatan/{note}/unarchive', [NoteController::class, 'unarchive'])->name('notes.unarchive');
Route::post('/catatan/archive-all', [NoteController::class, 'archiveAll'])->name('notes.archiveAll');
Route::post('/catatan/unarchive-all', [NoteController::class, 'unarchiveAll'])->name('notes.unarchiveAll');
