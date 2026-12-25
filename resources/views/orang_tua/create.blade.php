@extends('layouts.app')

@section('title', 'Tambah Orang Tua')

@section('content')

<div class="card">

    <h2>Tambah Data Orang Tua</h2>

    <form action="{{ route('orang-tua.store') }}" method="POST">

        @csrf

        @include('orang_tua.form')

    </form>

</div>

@endsection