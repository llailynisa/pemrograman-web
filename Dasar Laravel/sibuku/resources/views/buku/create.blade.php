@extends('layouts.app')
@section('title', 'Tambah Buku')
@section('content')
<section class="card"><h2>Tambah Buku</h2>
<form method="POST" action="{{ route('buku.store') }}">
    @include('buku._form')
</form></section>
@endsection