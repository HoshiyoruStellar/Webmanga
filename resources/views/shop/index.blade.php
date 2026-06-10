@extends('v_layouts.app')

@section('title', 'Menu - Japanese Fast Food')

@section('content')
<div class="shoku-page">
    <aside class="shoku-sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('frontend/images/shoku4.png') }}" alt="Logo ShokuX" class="restaurant-logo">
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><i class="fas fa-home"></i> Home</a>
            <a href="{{ route('v1.shop') }}" class="{{ request()->routeIs('v1.shop') ? 'active' : '' }}"><i class="fas fa-utensils"></i> Menu</a>
            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}"><i class="fas fa-tags"></i> Promo Codes</a>
            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}"><i class="fas fa-history"></i> Order History</a>
        </nav>

        <div class="sidebar-foot">
            <p>Open daily 10:00 ~ 22:00</p>
            <span class="badge bg-light text-dark">Free delivery over Rp 120.000</span>
        </div>
    </aside>

    <div class="shoku-content">
        <header class="shoku-header">
            <div class="search-box">
                <div class="logo-box">
                    <img src="{{ asset('frontend/images/shoku4.png') }}" alt="Logo ShokuX" class="restaurant-logo header-logo">
                </div>
                <div class="search-field">
                    <input type="search" placeholder="Search ramen, sushi, drinks..." id="menu-search">
                    <button class="btn btn-search"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="header-actions">
                <button class="btn btn-icon"><i class="fas fa-shopping-cart"></i> <span id="cart-count">0</span></button>
            </div>
        </header>

        <section class="shoku-filters">
            <div class="filter-label">Categories</div>
            <div class="category-tabs">
                @foreach ($categories as $category)
                    <a href="{{ route('v1.shop', ['category' => $category]) }}" class="category-tab {{ $activeCategory === $category ? 'active' : '' }}">{{ $category }}</a>
                @endforeach
            </div>
        </section>

        <section class="shoku-menu-grid">
            @foreach ($products as $product)
                <div class="card shoku-card">
                    <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->title }}">
                    <div class="card-body">
                        <div class="card-tags">
                            @foreach ($product->tags ?? [] as $tag)
                                <span>{{ $tag }}</span>
                            @endforeach
                        </div>
                        <h3>{{ $product->title }}</h3>
                        <p>{{ $product->description }}</p>
                        <div class="card-footer">
                            <div>
                                <strong class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                            </div>
                            <div class="card-actions">
                                <a href="{{ route('v1.shop.show', ['slug' => $product->slug]) }}" class="btn btn-outline-light">Detail</a>
                                <form action="{{ route('v1.cart.add', ['id' => $product->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-red add-to-cart" data-id="{{ $product->id }}" data-slug="{{ $product->slug }}" data-title="{{ $product->title }}" data-price="{{ $product->price }}">Tambah</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>
    </div>

    <aside class="shoku-summary-card">
        <div class="summary-head">
            <h4>Order Summary</h4>
            <p>Your cart is ready for checkout</p>
        </div>
        <div class="order-items" id="order-items">
            <div class="empty-cart">Pilih item dari menu untuk mulai berbelanja.</div>
        </div>
        <div class="summary-total">
            <div>
                <span>Subtotal</span>
                <strong id="cart-subtotal">Rp 0</strong>
            </div>
            <div>
                <span>Delivery</span>
                <strong>Rp 10.000</strong>
            </div>
            <div class="total-row">
                <span>Total</span>
                <strong id="cart-total">Rp 10.000</strong>
            </div>
        </div>
        <button class="btn btn-green btn-block" id="checkout-button">Bayar Sekarang</button>
        <button class="btn btn-secondary btn-block">Lihat Promo</button>
        <input type="hidden" id="checkout-url" value="{{ route('checkout') }}">
    </aside>
</div>
@endsection

@push('styles')
<style>
    .shoku-page {
        display: grid;
        grid-template-columns: 280px 1fr 320px;
        gap: 1.5rem;
        padding: 2rem;
        min-height: calc(100vh - 120px);
    }

    .shoku-sidebar {
        background: #d7263d;
        color: #fff;
        padding: 1.5rem;
        border-radius: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 80vh;
    }

    .sidebar-brand {
        display: flex;
        gap: 1rem;
        align-items: center;
        margin-bottom: 2rem;
    }

    .brand-mark {
        width: 50px;
        height: 50px;
        border-radius: 16px;
        background: #fff;
        color: #d7263d;
        display: grid;
        place-items: center;
        font-size: 1.4rem;
        font-weight: 800;
    }

    .sidebar-brand h1,
    .sidebar-brand p {
        margin: 0;
        color: #fff;
    }

    .sidebar-brand p {
        font-size: 0.95rem;
        opacity: 0.9;
    }

    .sidebar-nav a {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        color: #fff;
        padding: 0.85rem 1rem;
        border-radius: 14px;
        margin-bottom: 0.7rem;
        text-decoration: none;
        transition: background 0.2s ease;
    }

    .sidebar-nav a:hover,
    .sidebar-nav a.active {
        background: rgba(255, 255, 255, 0.16);
    }

    .sidebar-foot {
        margin-top: 2rem;
    }

    .shoku-content {
        background: #f8f8f8;
        padding: 1.8rem;
        border-radius: 24px;
        box-shadow: 0 20px 55px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
    }

    .shoku-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .search-box {
        display: grid;
        gap: 1rem;
        width: 100%;
    }

    .logo-box {
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .shoku-logo {
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #d7263d;
    }

    .search-field {
        display: flex;
        gap: 0.6rem;
    }

    .search-field input {
        flex: 1;
        border-radius: 16px;
        border: 1px solid #ddd;
        padding: 0.95rem 1rem;
        font-size: 0.95rem;
    }

    .btn-search {
        border-radius: 16px;
        background: #d7263d;
        color: #fff;
        border: none;
        padding: 0 1.2rem;
    }

    .header-actions {
        display: flex;
        gap: 0.8rem;
    }

    .btn-icon {
        min-width: 56px;
        border-radius: 16px;
        border: 1px solid #ddd;
        background: #fff;
        color: #333;
        padding: 0.9rem;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .btn-icon span {
        position: absolute;
        top: 8px;
        right: 10px;
        background: #d7263d;
        color: #fff;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        font-size: 0.75rem;
        display: grid;
        place-items: center;
    }

    .shoku-filters {
        margin-bottom: 1.5rem;
    }

    .filter-label {
        color: #7a7a7a;
        font-size: 0.9rem;
        margin-bottom: 0.8rem;
    }

    .category-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .category-tab {
        padding: 0.9rem 1.3rem;
        border-radius: 14px;
        background: #fff;
        border: 1px solid #ebebeb;
        color: #333;
        text-decoration: none;
        transition: transform 0.15s ease, background 0.15s ease;
    }

    .category-tab.active,
    .category-tab:hover {
        background: #d7263d;
        color: #fff;
        transform: translateY(-1px);
    }

    .shoku-menu-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
    }

    .shoku-card {
        border: none;
        border-radius: 24px;
        overflow: hidden;
        min-height: 460px;
        display: flex;
        flex-direction: column;
    }

    .shoku-card img {
        height: 220px;
        object-fit: cover;
    }

    .shoku-card .card-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 1.5rem;
    }

    .card-tags span {
        display: inline-block;
        font-size: 0.75rem;
        margin-right: 0.5rem;
        margin-bottom: 0.75rem;
        color: #d7263d;
        font-weight: 600;
    }

    .shoku-card h3 {
        margin-top: 0;
        margin-bottom: 0.9rem;
    }

    .shoku-card p {
        color: #6b6b6b;
        margin-bottom: 1.3rem;
    }

    .card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .price {
        font-size: 1.35rem;
        color: #111;
    }

    .card-actions {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .btn-red {
        background: #d7263d;
        border-color: #d7263d;
        color: #fff;
    }

    .shoku-summary-card {
        background: #fff;
        border-radius: 24px;
        padding: 1.5rem;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 2rem;
        height: fit-content;
    }

    .summary-head h4 {
        margin-bottom: 0.3rem;
    }

    .summary-head p {
        color: #7a7a7a;
        margin-bottom: 1.25rem;
    }

    .order-items {
        min-height: 180px;
        border: 1px solid #f0f0f0;
        border-radius: 18px;
        padding: 1rem;
        margin-bottom: 1.25rem;
        background: #fafafa;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.85rem 0;
        border-bottom: 1px solid #eee;
    }

    .order-item:last-child {
        border-bottom: 0;
    }

    .empty-cart {
        color: #7a7a7a;
    }

    .summary-total div {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.85rem;
        color: #555;
    }

    .total-row {
        font-size: 1.15rem;
        font-weight: 700;
        color: #111;
    }

    .btn-block {
        width: 100%;
        margin-top: 0.75rem;
    }

    .btn-green {
        background: #1f8a3a;
        border-color: #1f8a3a;
        color: #fff;
    }

    .btn-secondary {
        background: #f4f4f4;
        border-color: #f4f4f4;
        color: #333;
    }

    .restaurant-logo {
        max-height: 48px;
        max-width: 140px;
        display: block;
        width: auto;
    }

    .sidebar-foot p {
        font-size: 0.95rem;
        opacity: 1;
        font-weight: 600;
        margin-bottom: 0.75rem;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.85rem 0;
        border-bottom: 1px solid #eee;
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .order-item-meta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.5rem;
    }

    .remove-item {
        min-width: 96px;
    }

    @media (max-width: 1300px) {
        .shoku-page {
            grid-template-columns: 1fr 360px;
        }

        .shoku-menu-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 992px) {
        .shoku-page {
            grid-template-columns: 1fr;
        }

        .shoku-sidebar {
            min-height: auto;
        }

        .shoku-summary-card {
            position: relative;
            top: auto;
        }

        .shoku-menu-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    const cart = [];
    const orderItemsContainer = document.getElementById('order-items');
    const subtotalElement = document.getElementById('cart-subtotal');
    const totalElement = document.getElementById('cart-total');
    const cartCount = document.getElementById('cart-count');
    const checkoutButton = document.getElementById('checkout-button');
    const checkoutUrl = document.getElementById('checkout-url')?.value || null;
    const STORAGE_KEY = 'shokux-cart';
    const removeBaseUrl = "{!! url('v1/cart/remove') !!}";
    const csrfToken = '{{ csrf_token() }}';

    const savedCart = localStorage.getItem(STORAGE_KEY);
    if (savedCart) {
        try {
            const parsed = JSON.parse(savedCart);
            if (Array.isArray(parsed)) {
                cart.push(...parsed);
            }
        } catch (error) {
            localStorage.removeItem(STORAGE_KEY);
        }
    }

    function formatRupiah(value) {
        return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function refreshCart() {
        if (!orderItemsContainer || !subtotalElement || !totalElement) {
            return;
        }

        orderItemsContainer.innerHTML = '';
        if (cart.length === 0) {
            orderItemsContainer.innerHTML = '<div class="empty-cart">Pilih item dari menu untuk mulai berbelanja.</div>';
        }

        let subtotal = 0;

        cart.forEach(item => {
            subtotal += item.price * item.quantity;
            const itemRow = document.createElement('div');
            itemRow.className = 'order-item';
            itemRow.innerHTML = `
                <div>
                    <strong>${item.title}</strong>
                    <div class="text-muted">x${item.quantity}</div>
                </div>
                <div class="order-item-meta">
                    <strong>${formatRupiah(item.price * item.quantity)}</strong>
                    <form action="${removeBaseUrl}/${item.id}" method="POST" style="display:inline;">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <button type="submit" class="btn btn-sm btn-outline-danger remove-item">Hapus</button>
                    </form>
                </div>
            `;

            itemRow.querySelector('.remove-item')?.addEventListener('click', function() {
                const index = cart.findIndex(cartItem => cartItem.id === item.id);
                if (index !== -1) {
                    cart.splice(index, 1);
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
                }
            });

            orderItemsContainer.appendChild(itemRow);
        });

        localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
        subtotalElement.textContent = formatRupiah(subtotal);
        totalElement.textContent = formatRupiah(subtotal + 10000);

        if (cartCount) {
            cartCount.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
        }
    }

    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const id = Number(this.dataset.id);
            const slug = this.dataset.slug;
            const title = this.dataset.title;
            const price = Number(this.dataset.price);
            const existing = cart.find(item => item.id === id);

            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({ id, slug, title, price, quantity: 1, addons: [] });
            }
            refreshCart();
        });
    });

    if (checkoutButton) {
        checkoutButton.addEventListener('click', function() {
            if (cart.length === 0) {
                alert('Please add items to the cart before checkout.');
                return;
            }
            window.location.href = checkoutUrl;
        });
    }

    refreshCart();
</script>
@endpush
