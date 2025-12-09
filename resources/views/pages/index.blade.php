@extends('layouts.app')

@section('title', 'Beranda - TokoBagus')

@section('content')
<section class="hero">
    <h1>Selamat Datang di TokoBagus</h1>
    <p>Belanja mudah, cepat, dan terpercaya</p>
    <a href="{{ route('kategori') }}" class="cta-button">Mulai Belanja</a>
</section>

<section class="products">
    <h2 class="page-title">Produk Terlaris</h2>
    <div class="product-grid">
        @foreach($products as $product)
        <div class="product-card" data-product-id="{{ $product->id }}">
            <div class="product-image">{{ $product->icon }}</div>
            <div class="product-info">
                <div class="product-title">{{ $product->name }}</div>
                <div class="product-price">{{ $product->getPriceFormatted() }}</div>
                <button class="add-to-cart" onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, '{{ $product->icon }}')">
                    Tambah ke Keranjang
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endsection
