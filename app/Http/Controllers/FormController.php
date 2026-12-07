<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormController extends Controller
{
    public function cardpengaduan()
    {
        return view('pengaduan');
    }

    public function ajukan()
    {
        return view('ajukan');
    }

    public function riwayat()
    {
        $pengaduans = Pengaduan::where('user_id', Auth::id())->latest()->get();

        return view('riwayat', compact('pengaduans'));
    }

    public function request()
    {
        return view('request');
    }

    public function detail(Request $request)
    {
        $nomorTiket = $request->query('id');
        $pengaduan = Pengaduan::where('nomor_tiket', $nomorTiket)->firstOrFail();

        $isAdmin = strtolower((string) Auth::user()->role) === 'admin';
        abort_unless($isAdmin || (int) $pengaduan->user_id === (int) Auth::id(), 403);

        return view('detail', compact('pengaduan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'tipe' => 'required|in:incident,request',
            'jenis' => 'required|string|max:255',
            'ruang' => 'required|string|max:255',
            'detail' => 'required|string',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $pathBukti = null;
        if ($request->hasFile('bukti')) {
            $storedPath = $request->file('bukti')->store('bukti-pengaduan', 'google');
            if (! $storedPath) {
                return back()->withInput()->withErrors(['bukti' => 'Lampiran gagal diunggah. Silakan coba lagi.']);
            }

            $pathBukti = 'google-drive/'.$storedPath;
        }

        $nomorTiket = 'TKT-'.date('Ymd').'-'.rand(1000, 9999);

        Pengaduan::create([
            'user_id' => Auth::id(),
            'nomor_tiket' => $nomorTiket,
            'nama' => $validated['nama'],
            'unit' => $validated['unit'],
            'tipe' => $validated['tipe'],
            'jenis' => $validated['jenis'],
            'ruang' => $validated['ruang'],
            'detail' => $validated['detail'],
            'bukti' => $pathBukti,
            'status' => 'Baru',
        ]);

        return redirect()->route('riwayat')->with('success', 'Tiket berhasil diajukan dengan nomor: '.$nomorTiket);
    }

    public function storeRequest(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'urgency' => 'required|string',
            'category' => 'required|string',
            'device' => 'required|string',
            'location' => 'required|string',
            'masalah' => 'required|string|max:255',
            'description' => 'required|string',
            'attachments' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        $pathBukti = null;
        if ($request->hasFile('attachments')) {
            // Lampiran permintaan layanan tetap di storage lokal; Drive hanya untuk bukti pengaduan.
            $pathBukti = $request->file('attachments')->store('bukti-pengaduan', 'public');
            if (! $pathBukti) {
                return back()->withInput()->withErrors(['attachments' => 'Lampiran gagal diunggah. Silakan coba lagi.']);
            }
        }

        $nomorTiket = 'REQ-'.date('Ymd').'-'.rand(1000, 9999);

        Pengaduan::create([
            'user_id' => Auth::id(),
            'nomor_tiket' => $nomorTiket,
            'nama' => $validated['nama'],
            'unit' => $validated['device'],
            'tipe' => 'request',
            'jenis' => $validated['category'].' - '.$validated['masalah'],
            'ruang' => $validated['location'],
            'detail' => '[Urgensi: '.$validated['urgency']."]\n".$validated['description'],
            'bukti' => $pathBukti,
            'status' => 'Baru',
        ]);

        return redirect()->route('riwayat')->with('success', 'Permintaan layanan berhasil diajukan dengan nomor: '.$nomorTiket);
    }
}
