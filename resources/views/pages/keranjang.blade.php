@extends('layouts.app')

@section('title', 'Keranjang - TokoBagus')

@section('content')
<div class="empty-state" id="empty-state">
    <div class="empty-state-icon">🛒</div>
    <h2>Keranjang Belanja Kosong</h2>
    <p style="margin: 1rem 0;">Yuk, mulai belanja sekarang!</p>
    <a href="{{ route('home') }}" class="cta-button">Belanja Sekarang</a>
</div>

<div class="cart-container" style="display: none;">
    <div class="cart-items">
        <h2 class="page-title">Keranjang Belanja</h2>
        <div id="cart-items-container"></div>
    </div>

    <div class="cart-summary">
        <h3 style="margin-bottom: 1.5rem;">Ringkasan Belanja</h3>
        <div class="summary-row">
            <span>Subtotal</span>
            <span id="cart-subtotal">Rp 0</span>
        </div>
        <div class="summary-row">
            <span>Ongkir</span>
            <span id="cart-shipping">Rp 0</span>
        </div>
        <div class="summary-row summary-total">
            <span>Total</span>
            <span id="cart-total">Rp 0</span>
        </div>
        <button class="checkout-btn" onclick="checkout()">Checkout</button>
        <p style="text-align: center; margin-top: 1rem; font-size: 0.9rem; color: #666;">
            *Gratis ongkir untuk belanja di atas Rp 100.000
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Render cart saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        renderCart();
    });
</script>
@endpush
