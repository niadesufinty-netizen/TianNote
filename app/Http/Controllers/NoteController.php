<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::where('user_id', Auth::id())
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->get();

        return view('riwayat', compact('notes'));
    }

    public function create()
    {
        return view('catatan', ['note' => null]);
    }

    public function show($id)
    {
        $note = Note::where('user_id', Auth::id())->findOrFail($id);
        return view('catatan', compact('note'));
    }

    public function store(Request $request)
    {
        $note = Note::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul ?? 'Tanpa Judul',
            'isi' => $request->isi ?? '',
            'kategori' => $request->kategori ?? 'Umum',
            'tema' => $request->tema ?? 'basic',
            'is_pinned' => 0,
            'is_archived' => 0,
        ]);

        return response()->json([
            'success' => true,
            'id' => $note->id,
            'updated_at' => $note->updated_at->format('H:i:s'),
        ]);
    }

    public function update(Request $request, $id)
    {
        $note = Note::where('user_id', Auth::id())->findOrFail($id);
        $note->update($request->only(['judul', 'isi', 'kategori', 'tema']));

        return response()->json([
            'success' => true,
            'updated_at' => $note->updated_at->format('H:i:s'),
        ]);
    }

    
    public function destroy(Request $request, $id)
    {
        Note::where('user_id', Auth::id())->findOrFail($id)->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Catatan berhasil dihapus.');
    }

    public function pin($id): RedirectResponse
    {
        $note = Note::where('user_id', Auth::id())->findOrFail($id);
        $note->timestamps = false;
        $note->is_pinned = ! $note->is_pinned;
        $note->save();

        return back()->with('success', $note->is_pinned
            ? 'Catatan disematkan.'
            : 'Sematan catatan dilepas.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg,gif,webp', 'max:5120'],
            'note_id' => ['nullable', 'integer'],
        ]);

        $file = $request->file('image');
        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('uploads/notes');

        if (! file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $filename);

        return response()->json([
            'success' => true,
            'url' => asset('uploads/notes/' . $filename),
            'filename' => $filename,
        ]);
    }

    public function archive($id): RedirectResponse
    {
        $note = Note::where('user_id', Auth::id())->findOrFail($id);
        $note->timestamps = false;
        $note->is_archived = true;
        $note->save();

        return back()->with('success', 'Catatan diarsipkan.');
    }

    public function unarchive($id): RedirectResponse
    {
        $note = Note::where('user_id', Auth::id())->findOrFail($id);
        $note->timestamps = false;
        $note->is_archived = false;
        $note->save();

        return back()->with('success', 'Catatan dikembalikan dari arsip.');
    }

    public function archiveAll(): RedirectResponse
    {
        Note::where('user_id', Auth::id())
            ->where(function ($q) {
                $q->whereNull('is_archived')->orWhere('is_archived', '!=', 1);
            })
            ->update([
                'is_archived' => 1,
                'updated_at' => DB::raw('updated_at')
            ]);

        return back()->with('success', 'Semua catatan berhasil diarsipkan.');
    }

    public function unarchiveAll(): RedirectResponse
    {
        Note::where('user_id', Auth::id())
            ->where('is_archived', 1) 
            ->update([
                'is_archived' => 0,
                'updated_at' => DB::raw('updated_at')
            ]);

        return back()->with('success', 'Semua catatan berhasil dikembalikan dari arsip.');
    }
}