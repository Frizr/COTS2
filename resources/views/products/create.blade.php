@extends('layouts.app')

@section('content')
    <h1 class="mb-3">Create Produk</h1>

    <form method="POST" action="{{ route('products.store') }}">
        @include('products._form')
    </form>
@endsection
