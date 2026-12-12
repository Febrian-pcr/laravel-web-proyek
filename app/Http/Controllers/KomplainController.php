<?php

namespace App\Http\Controllers;

use App\Models\Komplain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomplainController extends Controller
{
    // Pelanggan mengirim laporan kerusakan
    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required|string|max:50',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:1000',
        ]);

        Komplain::create([
            'user_id' => Auth::id(),
            'nomor_kamar' => $request->nomor_kamar,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'status' => 'menunggu',
        ]);

        return redirect()->back()->with('success', 'Laporan kerusakan berhasil dikirim. Tim Wisma Kita akan segera menindaklanjuti.');
    }

    // Admin melihat daftar semua laporan kerusakan
    public function index()
    {
        $komplains = Komplain::with('user')->orderBy('id', 'desc')->get();
        return view('admin.komplain', compact('komplains'));
    }

    // Admin memperbarui status penanganan komplain
    public function updateStatus(Request $request, $id)
    {
        $komplain = Komplain::findOrFail($id);
        $komplain->status = $request->status;
        $komplain->save();

        return redirect()->back()->with('success', 'Status laporan kerusakan berhasil diperbarui!');
    }
}
