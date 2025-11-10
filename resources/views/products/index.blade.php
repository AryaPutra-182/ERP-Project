@extends('layouts.app')

@section('title', 'Daftar Produk & Bahan')

@section('content')

    <h1>{{ $title }}</h1>

    <a href="{{ route('products.create', ['type' => 'product']) }}" class="button-tambah">+ Buat Produk Baru</a>
    <a href="{{ route('products.create', ['type' => 'material']) }}" class="button-tambah">+ Buat Bahan Baru</a>

    <br><br>

    <div class="product-grid">

        @foreach ($products as $product)
            <a href="{{ route('products.show', $product->id) }}" class="product-card">
                <div class="card-image-container">
                    <img src="{{ $product->image_url ?? 'https://via.placeholder.com/150' }}" alt="{{ $product->name }}" class="card-image">
                    @if ($product->is_material)
                        <span class="badge badge-material card-badge">Bahan</span>
                    @endif
                </div>
                <div class="card-content">
                    <h4>{{ $product->name }}</h4>
                </div>
            </a>
        @endforeach

    </div>

@endsection