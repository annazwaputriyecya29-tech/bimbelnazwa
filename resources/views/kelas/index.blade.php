@extends('layouts.app')

@section('title', 'Data Kelas Bimbel')

@section('content')
<div class="card">
    <h2>Data Kelas Bimbel</h2>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('kelas.create') }}" class="btn">
        + Tambah Kelas
    </a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Tingkat</th>
                <th>Mata Pelajaran</th>
                <th>Biaya Bulanan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kelass as $kelas)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $kelas->nama_kelas }}</td>
                <td>{{ $kelas->tingkat }}</td>
                <td>{{ $kelas->mata_pelajaran }}</td>
                <td>Rp {{ number_format($kelas->biaya_bulanan, 0, ',', '.') }}</td>
                <td>
                    <a class="btn btn-edit"
                       href="{{ route('kelas.edit', $kelas->id) }}">Edit</a>

                    <form action="{{ route('kelas.destroy', $kelas->id) }}"
                          method="POST" style="display:inline"
                          onsubmit="return confirm('Hapus kelas ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Belum ada data kelas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection