<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $search = trim($validated['search'] ?? '');
        $query = Siswa::query()->latest();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('nama_siswa', 'like', "%{$search}%")
                    ->orWhere('nama_orang_tua', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $siswas = $query->paginate(10)->withQueryString();

        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->siswaRules());

        Siswa::create($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate($this->siswaRules());

        $siswa->update($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')
             ->with('success', 'Data siswa berhasil dihapus!');
    }

    private function siswaRules(): array
    {
        return [
            'nama_siswa' => ['required', 'string', 'max:255'],
            'nama_orang_tua' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'string', Rule::in(Siswa::JENIS_KELAMIN)],
            'umur' => ['required', 'integer', 'min:1'],
            'kelas' => ['required', 'string', Rule::in(Siswa::KELAS_OPTIONS)],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
        ];
    }
}