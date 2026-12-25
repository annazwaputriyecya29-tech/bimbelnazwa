@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
<div class="card">
    <h2>Edit Kelas Bimbel</h2>

    <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Kelas</label>
        <input name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>

        <label>Tingkat</label>
        <input name="tingkat" value="{{ old('tingkat', $kelas->tingkat) }}" required>

        <label>Mata Pelajaran</label>
        <input name="mata_pelajaran" value="{{ old('mata_pelajaran', $kelas->mata_pelajaran) }}" required>

        <label>Biaya Bulanan</label>
        <input type="number" name="biaya_bulanan" min="0" value="{{ old('biaya_bulanan', $kelas->biaya_bulanan) }}" required>

        <label>Keterangan</label>
        <textarea name="keterangan">{{ old('keterangan', $kelas->keterangan) }}</textarea>

        <br>
        <button class="btn">Perbarui</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-danger">Kembali</a>
    </form>
</div>
@endsection