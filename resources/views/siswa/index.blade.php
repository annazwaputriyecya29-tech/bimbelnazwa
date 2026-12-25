@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')

<div class="card">

    <h2>Data Siswa Bimbel Nazwa</h2>

    <a href="{{ route('siswa.create') }}" class="btn">
        + Tambah Siswa
    </a>

    <form action="{{ route('siswa.index') }}" method="GET" style="margin: 20px 0;">
        <label for="search">Cari siswa</label>
        <input
            id="search"
            type="search"
            name="search"
            value="{{ request('search') }}"
            maxlength="255"
            placeholder="Nama siswa, orang tua, kelas, atau nomor HP"
        >
        <button type="submit" class="btn">Cari</button>
        @if(request()->filled('search'))
            <a href="{{ route('siswa.index') }}" class="btn btn-danger">Reset</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Orang Tua</th>
                <th>Jenis Kelamin</th>
                <th>Umur</th>
                <th>Kelas</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($siswas as $siswa)
            <tr>
                <td>{{ $siswas->firstItem() + $loop->index }}</td>
                <td>{{ $siswa->nama_siswa }}</td>
                <td>{{ $siswa->nama_orang_tua }}</td>
                <td>{{ $siswa->jenis_kelamin }}</td>
                <td>{{ $siswa->umur }}</td>
                <td>{{ $siswa->kelas }}</td>
                <td>{{ $siswa->no_hp }}</td>

                <td>
                    <a href="{{ route('siswa.edit', $siswa->id) }}"
                       class="btn btn-edit">
                        Edit
                    </a>

                    <form action="{{ route('siswa.destroy', $siswa->id) }}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="8" style="text-align:center;">
                    {{ request()->filled('search') ? 'Tidak ada siswa yang cocok dengan pencarian.' : 'Belum ada data siswa.' }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $siswas->links() }}
    </div>

</div>

@endsection