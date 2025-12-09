// TokoBagus - Main JavaScript

// Inisialisasi Cart dari LocalStorage
let cart = JSON.parse(localStorage.getItem('tokobagus_cart')) || [];

// Update Cart Count
function updateCartCount() {
    const cartCount = document.getElementById('cart-count');
    if (cartCount) {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;

        // Animasi bounce
        cartCount.style.transform = 'scale(1.3)';
        setTimeout(() => {
            cartCount.style.transform = 'scale(1)';
        }, 200);
    }
}

// Add to Cart Function
function addToCart(productId, productName, productPrice, productIcon) {
    // Cek apakah produk sudah ada di cart
    const existingProduct = cart.find(item => item.id === productId);

    if (existingProduct) {
        existingProduct.quantity += 1;
    } else {
        cart.push({
            id: productId,
            name: productName,
            price: productPrice,
            icon: productIcon,
            quantity: 1
        });
    }

    // Simpan ke LocalStorage
    localStorage.setItem('tokobagus_cart', JSON.stringify(cart));

    // Update cart count
    updateCartCount();

    // Show notification
    showNotification(`${productName} berhasil ditambahkan ke keranjang!`);

    // Animasi button
    const button = event.target;
    button.textContent = '✓ Ditambahkan';
    button.style.background = '#028a0b';

    setTimeout(() => {
        button.textContent = 'Tambah ke Keranjang';
        button.style.background = '#03ac0e';
    }, 1500);
}

// Show Notification
function showNotification(message) {
    // Buat elemen notifikasi
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: #03ac0e;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 5px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 9999;
        animation: slideIn 0.3s ease-out;
    `;

    document.body.appendChild(notification);

    // Hapus setelah 3 detik
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Update Cart Quantity
function updateQuantity(productId, change) {
    const product = cart.find(item => item.id === productId);

    if (product) {
        product.quantity += change;

        if (product.quantity <= 0) {
            removeFromCart(productId);
        } else {
            localStorage.setItem('tokobagus_cart', JSON.stringify(cart));
            renderCart();
            updateCartCount();
        }
    }
}

// Remove from Cart
function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    localStorage.setItem('tokobagus_cart', JSON.stringify(cart));
    renderCart();
    updateCartCount();
    showNotification('Produk dihapus dari keranjang');
}

// Render Cart (untuk halaman keranjang)
function renderCart() {
    const cartContainer = document.getElementById('cart-items-container');
    const emptyState = document.querySelector('.empty-state');
    const cartSummary = document.querySelector('.cart-summary');

    if (!cartContainer) return;

    if (cart.length === 0) {
        if (emptyState) emptyState.style.display = 'block';
        if (cartSummary) cartSummary.style.display = 'none';
        cartContainer.innerHTML = '';
        return;
    }

    if (emptyState) emptyState.style.display = 'none';
    if (cartSummary) cartSummary.style.display = 'block';

    // Render cart items
    cartContainer.innerHTML = cart.map(item => `
        <div class="cart-item" data-product-id="${item.id}">
            <div class="cart-item-image">${item.icon}</div>
            <div class="cart-item-details">
                <h3>${item.name}</h3>
                <div class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</div>
                <div class="quantity-control">
                    <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                    <span style="margin: 0 1rem;">${item.quantity}</span>
                    <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                </div>
            </div>
            <div>
                <div class="cart-item-price" style="font-size: 1.4rem;">
                    Rp ${(item.price * item.quantity).toLocaleString('id-ID')}
                </div>
                <button class="remove-btn" onclick="removeFromCart(${item.id})">Hapus</button>
            </div>
        </div>
    `).join('');

    // Update summary
    updateCartSummary();
}

// Update Cart Summary
function updateCartSummary() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const shipping = subtotal >= 100000 ? 0 : 15000;
    const total = subtotal + shipping;

    const subtotalEl = document.getElementById('cart-subtotal');
    const shippingEl = document.getElementById('cart-shipping');
    const totalEl = document.getElementById('cart-total');

    if (subtotalEl) subtotalEl.textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
    if (shippingEl) shippingEl.textContent = shipping === 0 ? 'Gratis' : `Rp ${shipping.toLocaleString('id-ID')}`;
    if (totalEl) totalEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
}

// Checkout Function
function checkout() {
    if (cart.length === 0) {
        showNotification('Keranjang masih kosong!');
        return;
    }

    // Simulasi checkout
    showNotification('Fitur checkout akan segera hadir!');
}

// Search Function
function searchProducts() {
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        const query = searchInput.value.toLowerCase();
        showNotification(`Mencari: ${query}`);
        // Implementasi search logic disini
    }
}

// Smooth Scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add CSS Animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    .quantity-control {
        transition: all 0.3s ease;
    }

    .product-card {
        transition: transform 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
    }

    .cart-item {
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style);

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();

    // Jika di halaman keranjang, render cart
    if (document.getElementById('cart-items-container')) {
        renderCart();
    }

    // Add loading animation untuk images
    document.querySelectorAll('.product-image').forEach(img => {
        img.style.animation = 'fadeIn 0.5s ease';
    });
});

// Handle responsive menu (untuk mobile)
const navToggle = document.createElement('button');
navToggle.className = 'nav-toggle';
navToggle.innerHTML = '☰';
navToggle.style.cssText = `
    display: none;
    background: transparent;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: #333;

    @media (max-width: 768px) {
        display: block;
    }
`;

// Auto-hide notification on scroll
let lastScroll = 0;
window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;

    if (currentScroll > lastScroll && currentScroll > 100) {
        // Scrolling down
        document.querySelectorAll('.notification').forEach(n => {
            n.style.top = '20px';
        });
    }

    lastScroll = currentScroll;
});
