<?php

namespace App\Http\Controllers;

use App\Models\KelasBimbel;
use Illuminate\Http\Request;

class KelasBimbelController extends Controller
{
    public function index()
    {
        $kelass = KelasBimbel::latest()->get();
        return view('kelas.index', compact('kelass'));
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'tingkat' => 'required|string|max:100',
            'mata_pelajaran' => 'required|string|max:255',
            'biaya_bulanan' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        KelasBimbel::create($data);

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function edit(KelasBimbel $kelas)
    {
        return view('kelas.edit', compact('kelas'));
    }

    public function update(Request $request, KelasBimbel $kelas)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'tingkat' => 'required|string|max:100',
            'mata_pelajaran' => 'required|string|max:255',
            'biaya_bulanan' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $kelas->update($data);

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil diperbarui!');
    }

    public function destroy(KelasBimbel $kelas)
    {
        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil dihapus!');
    }
}