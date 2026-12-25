<?php

namespace App\Http\Controllers;

use App\Models\JadwalBelajar;
use App\Models\KelasBimbel;
use Illuminate\Http\Request;

class JadwalBelajarController extends Controller
{
    public function index()
    {
        $jadwals = JadwalBelajar::with('kelas')->latest()->get();

        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $kelass = KelasBimbel::all();

        return view('jadwal.create', compact('kelass'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kelas_bimbel_id' => 'required|exists:kelas_bimbels,id',
            'hari' => 'required|string',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'nama_pengajar' => 'required|string|max:255',
        ]);

        JadwalBelajar::create($data);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit(JadwalBelajar $jadwal)
    {
        $kelass = KelasBimbel::all();

        return view('jadwal.edit', compact('jadwal', 'kelass'));
    }

    public function update(Request $request, JadwalBelajar $jadwal)
    {
        $data = $request->validate([
            'kelas_bimbel_id' => 'required|exists:kelas_bimbels,id',
            'hari' => 'required|string',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'nama_pengajar' => 'required|string|max:255',
        ]);

        $jadwal->update($data);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy(JadwalBelajar $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus!');
    }
}