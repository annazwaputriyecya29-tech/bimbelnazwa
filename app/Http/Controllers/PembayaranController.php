<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with('siswa')->latest()->get();

        return view('pembayaran.index', compact('pembayarans'));
    }

    public function create()
    {
        $siswas = Siswa::all();

        return view('pembayaran.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'bulan' => 'required|string',
            'tahun' => 'required|integer|min:2020|max:2100',
            'tanggal_bayar' => 'nullable|date',
            'jumlah' => 'required|numeric|min:0',
            'status' => 'required|in:Lunas,Belum Lunas',
            'metode_pembayaran' => 'nullable|string|max:100',
        ]);

        Pembayaran::create($data);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dicatat!');
    }

    public function edit(Pembayaran $pembayaran)
    {
        $siswas = Siswa::all();

        return view('pembayaran.edit', compact('pembayaran', 'siswas'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'bulan' => 'required|string',
            'tahun' => 'required|integer|min:2020|max:2100',
            'tanggal_bayar' => 'nullable|date',
            'jumlah' => 'required|numeric|min:0',
            'status' => 'required|in:Lunas,Belum Lunas',
            'metode_pembayaran' => 'nullable|string|max:100',
        ]);

        $pembayaran->update($data);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil diperbarui!');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil dihapus!');
    }
}