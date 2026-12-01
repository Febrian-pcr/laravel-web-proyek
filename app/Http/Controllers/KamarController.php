<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;

class KamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::all();
        return view('admin.kamar.index', compact('kamar'));
    }

    public function create()
    {
        return view('admin.kamar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_kamar' => 'required|string|max:50',
            'tipe_kamar' => 'required|string|max:255',
            'harga_per_malam' => 'required|numeric|min:0',
            'status_kamar' => 'required|string|max:50',
        ]);

        Kamar::create([
            'no_kamar' => $request->no_kamar,
            'tipe_kamar' => $request->tipe_kamar,
            'harga_per_malam' => $request->harga_per_malam,
            'status_kamar' => $request->status_kamar,
        ]);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kamar = Kamar::findOrFail($id);
        return view('admin.kamar.edit', compact('kamar'));
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'no_kamar' => 'required|string|max:50',
            'tipe_kamar' => 'required|string|max:255',
            'harga_per_malam' => 'required|numeric|min:0',
            'status_kamar' => 'required|string|max:50',
        ]);

        $kamar = Kamar::findOrFail($id);$kamar->update([
            'no_kamar' => $request->no_kamar,
            'tipe_kamar' => $request->tipe_kamar,
            'harga_per_malam' => $request->harga_per_malam,
            'status_kamar' => $request->status_kamar,
        ]);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);$kamar->delete();

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil dihapus!');
    }

    public function kosongkan($id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->update([
            'status_kamar' => 'tersedia',
        ]);

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Kamar ' . $kamar->no_kamar . ' berhasil dikosongkan dan berstatus Tersedia!');
    }
}
