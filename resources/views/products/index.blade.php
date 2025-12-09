@extends('layouts.app')

@section('content')
    <h1 class="mb-3">Daftar Produk</h1>

    {{-- Pencarian by name (query string ?q=) --}}
    <form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="q" class="form-control"
                   placeholder="Cari nama produk..."
                   value="{{ $q }}">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Cari</button>
        </div>
        <div class="col-auto">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <a href="{{ route('products.create') }}" class="btn btn-success mb-3">+ Create</a>

    <table class="table table-bordered table-striped align-middle">
        <thead>
        <tr>
            <th style="width:60px;">ID</th>
            <th>Nama</th>
            <th style="width:120px;">Harga</th>
            <th style="width:100px;">Stok</th>
            <th style="width:180px;">Aksi</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ number_format($product->price, 0, ',', '.') }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    <a href="{{ route('products.edit', $product) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('products.destroy', $product) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin hapus produk ini?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada produk.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection