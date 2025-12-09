@csrf

<div class="mb-3">
    <label class="form-label">Nama Produk</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $product->name ?? '') }}">
    @error('name')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="number" name="price" class="form-control" step="0.01"
           value="{{ old('price', $product->price ?? 0) }}">
    @error('price')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Stok</label>
    <input type="number" name="stock" class="form-control"
           value="{{ old('stock', $product->stock ?? 0) }}">
    @error('stock')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi (opsional)</label>
    <textarea name="description" class="form-control" rows="3">
{{ old('description', $product->description ?? '') }}</textarea>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>