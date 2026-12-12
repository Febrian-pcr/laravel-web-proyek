<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Kamar;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservasiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tipe_kamar' => 'required',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'fasilitas_tambahan' => 'nullable|array',
        ]);

        $kamar = Kamar::whereRaw('LOWER(TRIM(tipe_kamar)) = ?', [strtolower(trim($request->tipe_kamar))])
            ->where(function ($query) {
                $query->whereNull('status_kamar')
                      ->orWhereRaw("LOWER(TRIM(status_kamar)) NOT IN ('terisi', 'penuh', 'booked', 'tidak tersedia')");
            })
            ->first();

        if (!$kamar) {
            return back()->withInput()->with('error', 'Maaf, tipe kamar ' . $request->tipe_kamar . ' sedang penuh / tidak tersedia. Silakan pilih tipe kamar lain.');
        }

        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $lama_menginap = max(1, $checkIn->diffInDays($checkOut));

        // Daftar harga fasilitas tambahan per malam
        $daftarHargaFasilitas = [
            'Kasur Ekstra (Extra Bed)' => 75000,
            'Paket Sarapan (2 Orang)' => 50000,
            'Handuk & Bantal Ekstra' => 25000,
        ];

        $biayaFasilitasPerMalam = 0;
        $fasilitasDipilih = [];

        if ($request->has('fasilitas_tambahan')) {
            foreach ($request->fasilitas_tambahan as $item) {
                if (isset($daftarHargaFasilitas[$item])) {
                    $biayaFasilitasPerMalam += $daftarHargaFasilitas[$item];
                    $fasilitasDipilih[] = $item;
                }
            }
        }

        $total_bayar = $lama_menginap * ($kamar->harga_per_malam + $biayaFasilitasPerMalam);

        $reservasi = Reservasi::create([
            'user_id' => Auth::id(),
            'kamar_id' => $kamar->id,
            'tgl_checkin' => $request->check_in,
            'tgl_checkout' => $request->check_out,
            'fasilitas_tambahan' => count($fasilitasDipilih) > 0 ? implode(', ', $fasilitasDipilih) : null,
            'total_bayar' => $total_bayar,
            'status_reservasi' => 'pending',
        ]);

        return redirect()->route('pembayaran.form', $reservasi->id)
            ->with('success', 'Pemesanan berhasil dibuat! Silakan selesaikan pembayaran melalui QRIS.');
    }
}
