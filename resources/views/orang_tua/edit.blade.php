@extends('layouts.app')

@section('title', 'Edit Orang Tua')

@section('content')

<div class="card">

    <h2>Edit Data Orang Tua</h2>

    <form action="{{ route('orang-tua.update', $orangTua->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('orang_tua.form')

    </form>

</div>

@endsection