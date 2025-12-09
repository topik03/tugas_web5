@extends('layouts.app')

@section('title', 'Promo - TokoBagus')

@section('content')
<div class="promo-banner">
    <h1>🎉 Promo Spesial Hari Ini!</h1>
    <p>Diskon hingga 70% untuk produk pilihan</p>
</div>

<section class="products">
    <h2 class="page-title">Produk Promo</h2>
    <div class="product-grid">
        @foreach($products as $product)
        <div class="product-card" data-product-id="{{ $product->id }}">
            <div class="product-image">{{ $product->icon }}</div>
            <div class="product-info">
                <div class="product-title">{{ $product->name }}</div>
                @if($product->original_price)
                <div>
                    <span class="original-price">{{ $product->getOriginalPriceFormatted() }}</span>
                    <span class="discount-badge">{{ $product->discount }}% OFF</span>
                </div>
                @endif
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
