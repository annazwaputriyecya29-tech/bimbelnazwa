@extends('layouts.app')

@section('title', 'Edit Pembayaran')

@section('content')
<div class="card">
    <h2>Edit Pembayaran</h2>

    <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Siswa</label>
        <select name="siswa_id" required>
            @foreach($siswas as $siswa)
                <option value="{{ $siswa->id }}"
                    @selected($pembayaran->siswa_id == $siswa->id)>
                    {{ $siswa->nama_siswa }}
                </option>
            @endforeach
        </select>

        <label>Bulan</label>
        <select name="bulan" required>
            @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $bulan)
                <option value="{{ $bulan }}"
                    @selected($pembayaran->bulan == $bulan)>
                    {{ $bulan }}
                </option>
            @endforeach
        </select>

        <label>Tahun</label>
        <input type="number" name="tahun" value="{{ $pembayaran->tahun }}" required>

        <label>Tanggal Bayar</label>
        <input type="date" name="tanggal_bayar"
               value="{{ $pembayaran->tanggal_bayar }}">

        <label>Jumlah Pembayaran</label>
        <input type="number" name="jumlah" min="0"
               value="{{ $pembayaran->jumlah }}" required>

        <label>Status</label>
        <select name="status">
            <option value="Belum Lunas" @selected($pembayaran->status == 'Belum Lunas')>Belum Lunas</option>
            <option value="Lunas" @selected($pembayaran->status == 'Lunas')>Lunas</option>
        </select>

        <label>Metode Pembayaran</label>
        <select name="metode_pembayaran">
            @foreach(['Tunai','Transfer','E-Wallet'] as $metode)
                <option value="{{ $metode }}"
                    @selected($pembayaran->metode_pembayaran == $metode)>
                    {{ $metode }}
                </option>
            @endforeach
        </select>

        <br>
        <button class="btn">Perbarui Pembayaran</button>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-danger">Kembali</a>
    </form>
</div>
@endsection