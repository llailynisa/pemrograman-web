@extends('layouts.app')
@section('title', 'Edit Buku')
@section('content')
<section class="card"><h2>Edit Buku</h2>
<form method="POST" action="{{ route('buku.update', $buku) }}">
    @method('PUT')
    @include('buku._form')
</form></section>
@endsection