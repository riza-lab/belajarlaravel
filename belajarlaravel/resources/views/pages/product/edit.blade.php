@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <h1>Edit Produk</h1>
    <hr>

    <form action="/product/{{ $product->id }}" method="POST" novalidate>
        @csrf
        @method('PUT')
        @include('pages.product._form')
        <button type="submit" class="btn btn-primary">Update Data</button>
        <a href="/product" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
