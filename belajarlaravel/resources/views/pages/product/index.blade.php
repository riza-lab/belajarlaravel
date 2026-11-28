@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <h1>Daftar produk kami</h1>
    <hr>

    <a href="/product/addProduct" class="btn btn-primary mb-3">Tambah Data</a>

    <div class="card">
        <div class="card-header">Produk Kami</div>
        <div class="card-body">
            <div class="alert alert-primary">
                <strong>Nama Toko :</strong> {{ $toko['nama'] }}<br>
                <strong>Alamat Toko :</strong> {{ $toko['alamat'] }}<br>
                <strong>Status Toko :</strong> {{ $toko['status'] }}
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <th>{{ $products->firstItem() + $loop->index }}</th>
                                <td>{{ $product->name_product }}</td>
                                <td>{{ $product->stock_product }}</td>
                                <td>Rp. {{ number_format($product->price_product, 0, ',', '.') }}</td>
                                <td>{{ $product->desc_product }}</td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalHapus"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name_product }}">Hapus</button>
                                    <a href="/product/{{ $product->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="/product/{{ $product->id }}" class="btn btn-info btn-sm">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">Belum ada data produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $products->links() }}
        </div>
    </div>

    <!-- Modal konfirmasi hapus -->
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">KONFIRMASI ULANG !!!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus produk <strong id="namaProduk"></strong>?
                    Data yang dihapus tidak dapat dikembalikan.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapus" action="" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const modalHapus = document.getElementById('modalHapus');
        modalHapus.addEventListener('show.bs.modal', function (event) {
            const tombol = event.relatedTarget;
            document.getElementById('namaProduk').textContent = tombol.getAttribute('data-name');
            document.getElementById('formHapus').action = '/product/' + tombol.getAttribute('data-id');
        });
    </script>
@endpush
