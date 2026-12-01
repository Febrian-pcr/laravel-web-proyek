<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Reservasi;

class AdminPelangganController extends Controller
{
    public function index()
    {
        // Ambil semua akun dengan role pelanggan
        $pelanggan = User::where('role', 'pelanggan')
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung total reservasi per user_id
        $jumlahReservasi = Reservasi::selectRaw('user_id, count(*) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        return view('admin.pelanggan.index', compact('pelanggan', 'jumlahReservasi'));
    }

    public function show($id)
    {
        $pelanggan = User::findOrFail($id);
        $reservasis = Reservasi::where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pelanggan.show', compact('pelanggan', 'reservasis'));
    }

    public function destroy($id)
    {
        $pelanggan = User::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Akun pelanggan berhasil dihapus!');
    }
}
