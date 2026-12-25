@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')
<div class="card">
    <h2>Edit Jadwal Belajar</h2>

    <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Pilih Kelas</label>
        <select name="kelas_bimbel_id" required>
            @foreach($kelass as $kelas)
                <option value="{{ $kelas->id }}"
                    @selected($jadwal->kelas_bimbel_id == $kelas->id)>
                    {{ $kelas->nama_kelas }}
                </option>
            @endforeach
        </select>

        <label>Hari</label>
        <select name="hari" required>
            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                <option value="{{ $hari }}"
                    @selected($jadwal->hari == $hari)>
                    {{ $hari }}
                </option>
            @endforeach
        </select>

        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai"
               value="{{ substr($jadwal->jam_mulai, 0, 5) }}" required>

        <label>Jam Selesai</label>
        <input type="time" name="jam_selesai"
               value="{{ substr($jadwal->jam_selesai, 0, 5) }}" required>

        <label>Nama Pengajar</label>
        <input name="nama_pengajar"
               value="{{ $jadwal->nama_pengajar }}" required>

        <br>
        <button class="btn">Perbarui Jadwal</button>
        <a href="{{ route('jadwal.index') }}" class="btn btn-danger">Kembali</a>
    </form>
</div>
@endsection