<?php
namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Reservasi;

class AdminController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with('pembayaran')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact('reservasi'));
    }

    public function konfirmasi($id)
    {
        $reservasi                   = \App\Models\Reservasi::with('kamar')->findOrFail($id);
        $reservasi->status_reservasi = 'selesai';
        $reservasi->save();

        // Otomatis ubah status kamar menjadi 'terisi' saat pembayaran lunas
        if ($reservasi->kamar) {
            $reservasi->kamar->status_kamar = 'terisi';
            $reservasi->kamar->save();
        }

        return redirect()->back()->with('success', 'Pembayaran #RES-' . $reservasi->id . ' berhasil diverifikasi dan kamar otomatis menjadi Terisi.');
    }

    public function checkout($id)
    {
        $reservasi                   = \App\Models\Reservasi::with('kamar')->findOrFail($id);
        $reservasi->status_reservasi = 'checkout';
        $reservasi->save();

        // Otomatis kembalikan status kamar menjadi 'tersedia' jika tidak ada tamu aktif lain
        if ($reservasi->kamar) {
            $masihAdaTamuAktif = \App\Models\Reservasi::where('kamar_id', $reservasi->kamar_id)
                ->where('id', '!=', $reservasi->id)
                ->where('status_reservasi', 'selesai')
                ->exists();

            if (! $masihAdaTamuAktif) {
                $reservasi->kamar->status_kamar = 'tersedia';
                $reservasi->kamar->save();
            }
        }

        return redirect()->back()->with('success', 'Check-out #RES-' . $reservasi->id . ' selesai. Status kamar otomatis kembali Tersedia.');
    }
}
