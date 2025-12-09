@extends('layouts.app')

@section('content')
    <h1 class="mb-3">Edit Produk</h1>

    <form method="POST" action="{{ route('products.update', $product) }}">
        @method('PUT')
        @include('products._form')
    </form>
@endsection
