@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <h1>Tentang Kami</h1>
    <hr>
    <table class="table table-bordered w-auto">
        <tr><th>Nama</th><td>{{ $nama }}</td></tr>
        <tr><th>Kelas</th><td>{{ $kelas }}</td></tr>
        <tr><th>NIM</th><td>{{ $nim }}</td></tr>
    </table>
@endsection
