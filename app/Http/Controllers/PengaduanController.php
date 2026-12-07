<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index()
    {
        return view('pengaduan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'bukti' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = $request->file('bukti')->store('bukti-pengaduan', 'google');

        Pengaduan::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'bukti' => $path,
        ]);

        return redirect()->back()->with('success', 'Pengaduan berhasil dikirim dan file tersimpan di Google Drive!');
    }

    public function downloadFile($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        abort_unless(
            (int) $pengaduan->user_id === (int) Auth::id() || strtolower((string) Auth::user()->role) === 'admin',
            403
        );

        abort_unless($pengaduan->bukti, 404);

        // Path dengan prefix baru jelas menunjuk Drive; path lama tetap dicari
        // di public storage agar lampiran yang sudah ada tetap bisa dibuka.
        $path = $pengaduan->bukti;
        if (str_starts_with($path, 'google-drive/')) {
            $disk = Storage::disk('google');
            $path = substr($path, strlen('google-drive/'));

            if (! $disk->exists($path)) {
                $legacyPath = 'google-drive/'.$path;
                abort_unless($disk->exists($legacyPath), 404);
                $path = $legacyPath;
            }
        } else {
            $disk = Storage::disk('public');
            abort_unless($disk->exists($path), 404);
        }

        $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';
        $fileName = basename($path);

        return response($disk->get($path), 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.addslashes($fileName).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
