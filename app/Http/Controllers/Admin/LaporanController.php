<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Menampilkan semua laporan dari semua user
    public function index()
    {
        // Mengambil semua laporan beserta data user (relasi)
        $laporans = Laporan::with('user')->latest()->get();
        return view('admin.laporan.index', compact('laporans'));
    }

    // Mengubah status laporan (misal: Selesai)
    public function updateStatus(Request $request, Laporan $laporan)
    {
        $request->validate([
            'status' => 'required|in:Belum Diproses,Selesai'
        ]);

        $laporan->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }
}
