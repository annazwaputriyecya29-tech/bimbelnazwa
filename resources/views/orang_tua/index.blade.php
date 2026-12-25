@extends('layouts.app')

@section('title', 'Data Orang Tua')

@section('content')

<div class="card">

    <h2>Data Orang Tua Siswa</h2>

    <a href="{{ route('orang-tua.create') }}" class="btn">
        + Tambah Orang Tua
    </a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Orang Tua</th>
                <th>Nomor HP</th>
                <th>Pekerjaan</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($orangTuas as $orangTua)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $orangTua->nama_orang_tua }}</td>
                <td>{{ $orangTua->no_hp }}</td>
                <td>{{ $orangTua->pekerjaan }}</td>
                <td>{{ $orangTua->alamat }}</td>

                <td>
                    <a href="{{ route('orang-tua.edit', $orangTua->id) }}"
                       class="btn btn-edit">
                        Edit
                    </a>

                    <form action="{{ route('orang-tua.destroy', $orangTua->id) }}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Hapus data ini?')">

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
                <td colspan="6" style="text-align:center;">
                    Belum ada data orang tua.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection