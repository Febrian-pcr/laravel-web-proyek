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

    public function laporanPendapatan(\Illuminate\Http\Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $statusFilter = $request->input('status', 'semua');

        $query = \App\Models\Reservasi::with(['user', 'kamar'])
            ->whereIn('status_reservasi', ['selesai', 'checkout']);

        if ($tanggalMulai) {
            $query->whereDate('tgl_checkin', '>=', $tanggalMulai);
        }

        if ($tanggalSelesai) {
            $query->whereDate('tgl_checkin', '<=', $tanggalSelesai);
        }

        if (in_array($statusFilter, ['selesai', 'checkout'])) {
            $query->where('status_reservasi', $statusFilter);
        }

        $transaksi = $query->latest()->get();

        $totalPendapatan = $transaksi->sum('total_bayar');
        $jumlahTransaksi = $transaksi->count();
        $rataRataTransaksi = $jumlahTransaksi > 0 ? ($totalPendapatan / $jumlahTransaksi) : 0;

        $pendapatanBulanIni = \App\Models\Reservasi::whereIn('status_reservasi', ['selesai', 'checkout'])
            ->whereMonth('tgl_checkin', \Carbon\Carbon::now()->month)
            ->whereYear('tgl_checkin', \Carbon\Carbon::now()->year)
            ->sum('total_bayar');

        return view('admin.laporan_pendapatan', compact(
            'transaksi',
            'totalPendapatan',
            'jumlahTransaksi',
            'rataRataTransaksi',
            'pendapatanBulanIni',
            'tanggalMulai',
            'tanggalSelesai',
            'statusFilter'
        ));
    }
}
