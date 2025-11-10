@extends('layouts.app')

@section('title', $product->name)

@section('content')

    <a href="{{ route('products.index') }}" class="button-kembali">&larr; Kembali ke Daftar</a>

    <h1>Detail: {{ $product->name }}</h1>

    <div class="detail-layout">
        <div class="detail-kiri">
            <img src="{{ $product->image_url ?? 'https://via.placeholder.com/300' }}" alt="{{ $product->name }}" class="detail-image">
            <div class="detail-info">
                <strong>Tipe:</strong> 
                @if ($product->is_material)
                    <span class="badge badge-material">Bahan</span>
                @else
                    <span class="badge badge-product">Produk</span>
                @endif
            </div>
            <div class="detail-info">
                <strong>Kategori:</strong> {{ $product->kategori ?? '-' }}
            </div>
            <div class="detail-info">
                <strong>Referensi:</strong> {{ $product->referensi ?? '-' }}
            </div>
        </div>

        <div class="detail-kanan">
            <h2>Info Finansial</h2>
            <div class="info-box">
                <label>Cost</label>
                <span>Rp {{ number_format($product->cost_price, 0, ',', '.') }}</span>
            </div>

            @if (!$product->is_material)
            <div class="info-box">
                <label>Harga Jual</label>
                <span>Rp {{ number_format($product->list_price, 0, ',', '.') }}</span>
            </div>
            @endif

            <h2 style="margin-top: 30px;">Catatan</h2>
            <div class="catatan-box">
                {!! nl2br(e($product->notes)) !!} </div>
                <div class="action-buttons">
        <a href="{{ route('products.edit', $product->id) }}" class="button-edit">Edit Produk</a>

        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
            @csrf
            @method('DELETE') <button type="submit" class="button-delete">Hapus Produk</button>
        </form>
    </div>
        </div>
    </div>
    

@endsection