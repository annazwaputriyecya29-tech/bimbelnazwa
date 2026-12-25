@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')

<div class="card">
    <h2>Edit Data Siswa</h2>

    <form action="{{ route('siswa.update', $siswa->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('siswa.form')
    </form>
</div>

@endsection