@extends('layouts.app')

@section('title', 'Tambah Pembayaran')

@section('content')
<div class="card">
    <h2>Tambah Pembayaran</h2>

    @if($siswas->isEmpty())
        <p>Tambahkan siswa terlebih dahulu sebelum mencatat pembayaran.</p>
        <a href="{{ route('siswa.create') }}" class="btn">Tambah Siswa</a>
    @else
        <form action="{{ route('pembayaran.store') }}" method="POST">
            @csrf

            <label>Nama Siswa</label>
            <select name="siswa_id" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}">
                        {{ $siswa->nama_siswa }}
                    </option>
                @endforeach
            </select>

            <label>Bulan</label>
            <select name="bulan" required>
                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $bulan)
                    <option value="{{ $bulan }}">{{ $bulan }}</option>
                @endforeach
            </select>

            <label>Tahun</label>
            <input type="number" name="tahun" value="{{ date('Y') }}" required>

            <label>Tanggal Bayar</label>
            <input type="date" name="tanggal_bayar">

            <label>Jumlah Pembayaran</label>
            <input type="number" name="jumlah" min="0" required>

            <label>Status</label>
            <select name="status" required>
                <option value="Belum Lunas">Belum Lunas</option>
                <option value="Lunas">Lunas</option>
            </select>

            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran">
                <option value="">-- Pilih Metode --</option>
                <option value="Tunai">Tunai</option>
                <option value="Transfer">Transfer</option>
                <option value="E-Wallet">E-Wallet</option>
            </select>

            <br>
            <button class="btn">Simpan Pembayaran</button>
            <a href="{{ route('pembayaran.index') }}" class="btn btn-danger">Kembali</a>
        </form>
    @endif
</div>
@endsection