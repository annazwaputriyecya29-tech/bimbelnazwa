@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="card">
    <h2>Tambah Jadwal Belajar</h2>

    @if($kelass->isEmpty())
        <p>Tambahkan kelas bimbel terlebih dahulu.</p>
        <a href="{{ route('kelas.create') }}" class="btn">Tambah Kelas</a>
    @else
        <form action="{{ route('jadwal.store') }}" method="POST">
            @csrf

            <label>Pilih Kelas</label>
            <select name="kelas_bimbel_id" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($kelass as $kelas)
                    <option value="{{ $kelas->id }}">
                        {{ $kelas->nama_kelas }}
                    </option>
                @endforeach
            </select>

            <label>Hari</label>
            <select name="hari" required>
                <option value="">-- Pilih Hari --</option>
                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                    <option value="{{ $hari }}">{{ $hari }}</option>
                @endforeach
            </select>

            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" required>

            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" required>

            <label>Nama Pengajar</label>
            <input name="nama_pengajar" required>

            <br>
            <button class="btn">Simpan Jadwal</button>
            <a href="{{ route('jadwal.index') }}" class="btn btn-danger">Kembali</a>
        </form>
    @endif
</div>
@endsection