@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="card">
    <h2>Data Pembayaran Siswa</h2>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('pembayaran.create') }}" class="btn">
        + Tambah Pembayaran
    </a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pembayarans as $pembayaran)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pembayaran->siswa->nama_siswa }}</td>
                <td>{{ $pembayaran->bulan }}</td>
                <td>{{ $pembayaran->tahun }}</td>
                <td>Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</td>
                <td>{{ $pembayaran->status }}</td>
                <td>
                    <a class="btn btn-edit"
                       href="{{ route('pembayaran.edit', $pembayaran->id) }}">Edit</a>

                    <form action="{{ route('pembayaran.destroy', $pembayaran->id) }}"
                          method="POST" style="display:inline"
                          onsubmit="return confirm('Hapus pembayaran ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7">Belum ada data pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection