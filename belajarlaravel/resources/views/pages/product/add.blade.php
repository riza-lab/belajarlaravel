@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h1>Tambah Produk</h1>
    <hr>

    <form action="/product/store" method="POST" novalidate>
        @csrf
        @include('pages.product._form')
        <button type="submit" class="btn btn-primary">Simpan Data</button>
        <a href="/product" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
