@extends('layouts.app')

@section('title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <h1>{{ isset($category) ? 'Edit Kategori' : 'Tambah Kategori' }}</h1>
    <hr>

    <form action="{{ isset($category) ? '/category/'.$category->id : '/category' }}" method="POST" novalidate>
        @csrf
        @if (isset($category))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="name_category" class="form-label">Nama Kategori</label>
            <input type="text" id="name_category" name="name_category"
                   class="form-control @error('name_category') is-invalid @enderror"
                   value="{{ old('name_category', $category->name_category ?? '') }}">
            @error('name_category') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="desc_category" class="form-label">Deskripsi</label>
            <textarea id="desc_category" name="desc_category" rows="3"
                      class="form-control @error('desc_category') is-invalid @enderror">{{ old('desc_category', $category->desc_category ?? '') }}</textarea>
            @error('desc_category') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Data</button>
        <a href="/category" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
