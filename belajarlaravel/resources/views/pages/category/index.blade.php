@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')
    <h1>Daftar Kategori</h1>
    <hr>

    <a href="/category/create" class="btn btn-primary mb-3">Tambah Data</a>

    <div class="card">
        <div class="card-header">Kategori Kami</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <th>{{ $categories->firstItem() + $loop->index }}</th>
                                <td>{{ $category->name_category }}</td>
                                <td>{{ $category->desc_category }}</td>
                                <td>
                                    <a href="/category/{{ $category->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="/category/{{ $category->id }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">Belum ada data kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="mb-0">
                Halaman : {{ $categories->currentPage() }}<br>
                Jumlah Data : {{ $categories->total() }}<br>
                Data Per Halaman : {{ $categories->perPage() }}
            </p>
            {{ $categories->links() }}
        </div>
    </div>
@endsection
