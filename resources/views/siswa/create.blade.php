@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')

<div class="card">
    <h2>Tambah Data Siswa</h2>

    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf

        @include('siswa.form')
    </form>
</div>

@endsection