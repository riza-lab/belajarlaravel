@php $p = $product ?? null; @endphp

<div class="mb-3">
    <label for="name_product" class="form-label">Nama Produk</label>
    <input type="text" id="name_product" name="name_product"
           class="form-control @error('name_product') is-invalid @enderror"
           value="{{ old('name_product', $p->name_product ?? '') }}">
    @error('name_product') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="stock_product" class="form-label">Stok Produk</label>
    <input type="text" id="stock_product" name="stock_product" inputmode="numeric"
           class="form-control @error('stock_product') is-invalid @enderror"
           value="{{ old('stock_product', $p->stock_product ?? '') }}">
    @error('stock_product') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="price_product" class="form-label">Harga Produk</label>
    <input type="text" id="price_product" name="price_product" inputmode="numeric"
           class="form-control @error('price_product') is-invalid @enderror"
           value="{{ old('price_product', $p->price_product ?? '') }}">
    @error('price_product') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="desc_product" class="form-label">Deskripsi Produk</label>
    <textarea id="desc_product" name="desc_product" rows="3"
              class="form-control @error('desc_product') is-invalid @enderror">{{ old('desc_product', $p->desc_product ?? '') }}</textarea>
    @error('desc_product') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
