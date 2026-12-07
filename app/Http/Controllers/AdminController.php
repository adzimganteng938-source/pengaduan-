<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pengaduans = Pengaduan::latest()->get();

        return view('admin.admin', compact('pengaduans'));
    }

    public function tiket()
    {
        $pengaduans = Pengaduan::latest()->get();

        return view('admin.tiket', compact('pengaduans'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        $pengaduan = Pengaduan::where('nomor_tiket', $id)->firstOrFail();
        $pengaduan->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate(['ids' => 'required|array']);
        Pengaduan::whereIn('nomor_tiket', $request->ids)->delete();

        return response()->json(['success' => true]);
    }
}
