@extends('layouts.app')

@section('title', 'Dashboard Bimbel Nazwa')

@section('content')

<div class="card">
    <h1>Selamat Datang di Bimbel Nazwa! 👋</h1>

    <p>
        Sistem Informasi Bimbingan Belajar Anak.
        Kelola seluruh administrasi bimbel dengan mudah.
    </p>
</div>

<div class="card">
    <h2>Menu Aplikasi</h2>

    <p>📚 <a href="{{ route('siswa.index') }}">Data Siswa</a></p>

    <p>👨‍👩‍👧 <a href="{{ route('orang-tua.index') }}">Data Orang Tua</a></p>

    <p>📝 <a href="{{ route('kelas.index') }}">Data Kelas Bimbel</a></p>

    <p>📅 <a href="{{ route('jadwal.index') }}">Jadwal Belajar</a></p>

    <p>💰 <a href="{{ route('pembayaran.index') }}">Pembayaran</a></p>
</div>

@endsection