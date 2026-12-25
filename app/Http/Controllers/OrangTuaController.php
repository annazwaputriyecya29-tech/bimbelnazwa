<?php

namespace App\Http\Controllers;

use App\Models\OrangTua;
use Illuminate\Http\Request;

class OrangTuaController extends Controller
{
    public function index()
    {
        $orangTuas = OrangTua::latest()->get();

        return view('orang_tua.index', compact('orangTuas'));
    }

    public function create()
    {
        return view('orang_tua.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_orang_tua' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'pekerjaan' => 'required|string|max:255',
            'alamat' => 'required|string',
        ]);

        OrangTua::create($data);

        return redirect()->route('orang-tua.index')
            ->with('success', 'Data orang tua berhasil ditambahkan!');
    }

    public function edit(OrangTua $orangTua)
    {
        return view('orang_tua.edit', compact('orangTua'));
    }

    public function update(Request $request, OrangTua $orangTua)
    {
        $data = $request->validate([
            'nama_orang_tua' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'pekerjaan' => 'required|string|max:255',
            'alamat' => 'required|string',
        ]);

        $orangTua->update($data);

        return redirect()->route('orang-tua.index')
            ->with('success', 'Data orang tua berhasil diperbarui!');
    }

    public function destroy(OrangTua $orangTua)
    {
        $orangTua->delete();

        return redirect()->route('orang-tua.index')
            ->with('success', 'Data orang tua berhasil dihapus!');
    }
}