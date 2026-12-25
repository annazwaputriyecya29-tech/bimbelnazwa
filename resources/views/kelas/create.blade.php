@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
<div class="card">
    <h2>Tambah Kelas Bimbel</h2>

    <form action="{{ route('kelas.store') }}" method="POST">
        @csrf

        <label>Nama Kelas</label>
        <input name="nama_kelas" value="{{ old('nama_kelas') }}" required>

        <label>Tingkat</label>
        <input name="tingkat" value="{{ old('tingkat') }}" placeholder="Contoh: SD Kelas 3" required>

        <label>Mata Pelajaran</label>
        <input name="mata_pelajaran" value="{{ old('mata_pelajaran') }}" placeholder="Contoh: Matematika" required>

        <label>Biaya Bulanan</label>
        <input type="number" name="biaya_bulanan" min="0" value="{{ old('biaya_bulanan') }}" required>

        <label>Keterangan</label>
        <textarea name="keterangan">{{ old('keterangan') }}</textarea>

        <br>
        <button class="btn">Simpan</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-danger">Kembali</a>
    </form>
</div>
@endsection