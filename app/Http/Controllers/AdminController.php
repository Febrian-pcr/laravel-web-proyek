<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use App\Models\Kamar;

class AdminController extends Controller
{
    public function index()
    {
        // Ambil semua reservasi beserta relasi pembayarannya
        $reservasi = Reservasi::orderBy('created_at', 'desc')->get();
        return view('admin.dashboard', compact('reservasi'));
    }

    public function konfirmasi($id)
    {
        // 1. Ubah status reservasi menjadi selesai
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->status_reservasi = 'selesai';
        $reservasi->save();

        // 2. Ubah status kamar terkait menjadi 'terisi' secara otomatis
        if ($reservasi->kamar_id) {
            $kamar = Kamar::find($reservasi->kamar_id);
            if ($kamar) {
                $kamar->status_kamar = 'terisi';
                $kamar->save();
            }
        }

        return redirect()->back()->with('success', 'Pesanan berhasil dikonfirmasi dan status kamar otomatis berubah menjadi Terisi!');
    }
}
