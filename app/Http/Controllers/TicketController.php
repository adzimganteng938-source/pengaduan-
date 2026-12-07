<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class TicketController extends Controller
{
    public function edit($id)
    {
        $pengaduan = Pengaduan::where('nomor_tiket', $id)->firstOrFail();
        $this->authorizeOwnerOrAdmin($pengaduan);

        return view('edit', compact('pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ruang' => 'required|string|max:255',
            'detail' => 'required|string',
        ]);

        $pengaduan = Pengaduan::where('nomor_tiket', $id)->firstOrFail();
        $this->authorizeOwnerOrAdmin($pengaduan);
        $pengaduan->update([
            'ruang' => $request->ruang,
            'detail' => $request->detail,
        ]);

        return redirect()->route('riwayat')->with('success', 'Tiket '.$id.' berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pengaduan = Pengaduan::where('nomor_tiket', $id)->firstOrFail();
        $this->authorizeOwnerOrAdmin($pengaduan);
        $pengaduan->delete();

        return redirect()->route('riwayat')->with('success', 'Tiket '.$id.' berhasil dihapus!');
    }

    public function updateApproval(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'komentar' => 'nullable|string',
        ]);

        $pengaduan = Pengaduan::where('nomor_tiket', $id)->firstOrFail();

        $hasColumn = Schema::hasColumn('pengaduans', 'alasan_reject');
        if (! $hasColumn) {
            try {
                Schema::table('pengaduans', function ($table) {
                    $table->text('alasan_reject')->nullable();
                });
                $hasColumn = true;
            } catch (\Throwable $e) {
                $hasColumn = false;
            }
        }

        if ($request->action === 'approve') {
            $pengaduan->status = 'Solved';
            if ($hasColumn) {
                $pengaduan->alasan_reject = null;
            }
            $pengaduan->save();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'status' => 'Solved',
                    'message' => 'Tiket berhasil disetujui (Status: Solved).',
                ]);
            }

            return redirect()->route('riwayat')->with('success', 'Tiket '.$id.' berhasil disetujui (Status: Solved).');
        }

        if ($request->action === 'reject') {
            $pengaduan->status = 'Ditunda';
            $komentar = trim((string) $request->komentar);

            if ($hasColumn) {
                $pengaduan->alasan_reject = $komentar;
            } elseif (! empty($komentar)) {
                $pengaduan->detail = $pengaduan->detail."\n\n[Alasan Reject: ".$komentar.']';
            }
            $pengaduan->save();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'status' => 'Ditunda',
                    'alasan' => $komentar,
                    'message' => 'Tiket berhasil direject (Status: Ditunda).',
                ]);
            }

            return redirect()->route('riwayat')->with('success', 'Tiket '.$id.' berhasil direject (Status: Ditunda).');
        }

        return response()->json(['success' => false, 'message' => 'Aksi tidak valid.'], 400);
    }

    private function authorizeOwnerOrAdmin(Pengaduan $pengaduan): void
    {
        $isAdmin = strtolower((string) Auth::user()->role) === 'admin';

        abort_unless($isAdmin || (int) $pengaduan->user_id === (int) Auth::id(), 403);
    }
}
