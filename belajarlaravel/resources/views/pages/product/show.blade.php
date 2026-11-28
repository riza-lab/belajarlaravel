@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
    <h1>Detail Produk</h1>
    <hr>

    <div class="card">
        <div class="card-header">{{ $product->name_product }}</div>
        <div class="card-body">
            <table class="table table-bordered w-auto">
                <tr><th>Nama Produk</th><td>{{ $product->name_product }}</td></tr>
                <tr><th>Stok</th><td>{{ $product->stock_product }}</td></tr>
                <tr><th>Harga</th><td>Rp. {{ number_format($product->price_product, 0, ',', '.') }}</td></tr>
                <tr><th>Deskripsi</th><td>{{ $product->desc_product }}</td></tr>
            </table>
            <a href="/product" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
