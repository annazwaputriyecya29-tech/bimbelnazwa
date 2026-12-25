@extends('layouts.app')

@section('title', 'Jadwal Belajar')

@section('content')
<div class="card">
    <h2>Jadwal Belajar</h2>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('jadwal.create') }}" class="btn">
        + Tambah Jadwal
    </a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kelas</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Pengajar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwals as $jadwal)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $jadwal->kelas->nama_kelas }}</td>
                <td>{{ $jadwal->hari }}</td>
                <td>{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                <td>{{ $jadwal->nama_pengajar }}</td>
                <td>
                    <a class="btn btn-edit"
                       href="{{ route('jadwal.edit', $jadwal->id) }}">Edit</a>

                    <form action="{{ route('jadwal.destroy', $jadwal->id) }}"
                          method="POST" style="display:inline"
                          onsubmit="return confirm('Hapus jadwal ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6">Belum ada jadwal belajar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection