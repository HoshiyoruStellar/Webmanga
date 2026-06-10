@extends('v_layouts.app')

@section('title', $product->title . ' - ShokuX Menu')

@section('content')
<div class="container py-5">
    <div class="row gx-5">
        <div class="col-lg-8">
            <div class="card rounded-4 shadow-sm p-4 mb-4">
                <form id="cart-add-form" action="{{ route('v1.cart.add', ['id' => $product->id]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="quantity" id="cart-quantity" value="1">
                    <input type="hidden" id="product-data" data-id="{{ $product->id }}" data-slug="{{ $product->slug }}" data-title="{{ $product->title }}" data-price="{{ $product->price }}" data-image="{{ $product->image }}" data-addons="{{ htmlentities(json_encode($product->addons ?? []), ENT_QUOTES, 'UTF-8') }}">

                    <div class="text-center mb-4">
                        <img src="{{ $product->image }}" alt="{{ $product->title }}" style="width: 100%; max-width: 400px; border-radius: 12px;">
                    </div>

                    <div class="detail-header mb-4">
                        <div>
                            <span class="badge bg-danger" style="font-size: 0.9rem;">{{ $product->category }}</span>
                            <h2 class="mt-3 mb-2">{{ $product->title }}</h2>
                        </div>
                        <div class="text-danger" style="font-size: 1.8rem; font-weight: bold;">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    </div>
                    <p class="text-muted">{{ $product->description }}</p>

                    <hr class="my-4">

                    <div class="mb-4">
                        <h5 class="mb-3">📋 Tersedia Add-ons:</h5>
                        <div class="row g-2">
                            @foreach ($product->addons ?? [] as $addon)
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3" style="background: #f8f8f8; border-left: 3px solid #d7263d;">
                                        <strong>{{ $addon['name'] }}</strong><br>
                                        <small class="text-muted">+Rp {{ number_format($addon['price'], 0, ',', '.') }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <small class="text-muted mt-3 d-block">💡 Customization produk dilakukan di tahap checkout</small>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <div class="quantity-selector">
                            <button type="button" class="btn btn-light qty-btn" id="qty-decrease">−</button>
                            <span id="qty-count" style="width: 40px; text-align: center;">1</span>
                            <button type="button" class="btn btn-light qty-btn" id="qty-increase">+</button>
                        </div>
                        <button type="submit" id="add-to-cart" class="btn btn-danger btn-lg" style="flex: 1; border-radius: 12px;">🛒 Tambah ke Keranjang</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card rounded-4 shadow-sm p-4 mb-4" style="background: #f8f8f8;">
                <h5 class="mb-3">✅ Cara Pesan</h5>
                <ol class="small">
                    <li class="mb-2"><strong>Pilih item</strong> dan tentukan jumlahnya</li>
                    <li class="mb-2"><strong>Tambah ke keranjang</strong> - tidak perlu custom di sini</li>
                    <li class="mb-2"><strong>Buka keranjang</strong> atau lanjut belanja</li>
                    <li class="mb-2"><strong>Klik Bayar Sekarang</strong></li>
                    <li><strong>Di checkout:</strong> atur add-on, lokasi, & catatan</li>
                </ol>
            </div>

            <div class="card rounded-4 shadow-sm p-4">
                <h5 class="mb-3">📦 Ringkasan</h5>
                <div class="mb-3">
                    <small class="text-muted">Item:</small><br>
                    <strong id="preview-title">{{ $product->title }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Harga (per item):</small><br>
                    <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                </div>
                <div>
                    <small class="text-muted">Kuantitas:</small><br>
                    <strong id="preview-qty">1</strong>
                </div>
                <hr>
                <div class="text-muted text-sm">
                    ✓ Customization dilakukan di checkout<br>
                    ✓ Add-ons bisa dipilih kemudian
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<style>
    .shoku-detail-card,
    .checkout-panel {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 20px 55px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .detail-image {
        height: 360px;
        background-size: cover;
        background-position: center;
    }

    .detail-body {
        padding: 2rem;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }

    .detail-badge {
        background: #d7263d;
        color: #fff;
        padding: 0.35rem 0.9rem;
        border-radius: 999px;
        font-size: 0.85rem;
        display: inline-block;
        margin-bottom: 0.8rem;
    }

    .detail-header h1 {
        margin: 0;
        font-size: 2rem;
        line-height: 1.1;
    }

    .detail-price {
        font-size: 1.75rem;
        font-weight: 800;
        color: #111;
    }

    .detail-section {
        margin-top: 1.75rem;
    }

    .addons-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .addon-card {
        display: flex;
        align-items: flex-start;
        gap: 0.85rem;
        border-radius: 18px;
        padding: 1rem;
        border: 1px solid #ececec;
        cursor: pointer;
        transition: border-color 0.2s ease, transform 0.2s ease;
    }

    .addon-card:hover {
        transform: translateY(-1px);
        border-color: #d7263d;
    }

    .addon-card input {
        margin-top: 0.35rem;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 1rem;
        border: 1px solid #ececec;
        border-radius: 14px;
        padding: 0.5rem 1rem;
        min-width: 160px;
    }

    .qty-btn {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        border: 1px solid #ddd;
        background: #fff;
    }

    #qty-count {
        font-size: 1.05rem;
        min-width: 25px;
        text-align: center;
    }

    .checkout-panel {
        padding: 2rem;
    }

    .checkout-panel h3 {
        margin-bottom: 1.5rem;
    }

    .checkout-box {
        background: #f8f8f8;
        border-radius: 20px;
        padding: 1.3rem 1.5rem;
        margin-bottom: 1.25rem;
    }

    .summary-row,
    .payment-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .total-row {
        font-weight: 700;
        font-size: 1.1rem;
        color: #111;
    }

    .payment-btn {
        width: 100%;
        border-radius: 14px;
        border: 1px solid #ddd;
        padding: 0.9rem 1rem;
        background: #fff;
        color: #333;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .payment-btn.active,
    .payment-btn:hover {
        background: #d7263d;
        color: #fff;
        border-color: #d7263d;
    }

    .btn-block {
        width: 100%;
    }

    @media (max-width: 992px) {
        .addons-grid {
            grid-template-columns: 1fr;
        }

        .checkout-panel {
            padding: 1.25rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productData = document.getElementById('product-data');
        const detailImage = document.querySelector('.detail-image');
        const qtyCount = document.getElementById('qty-count');
        const qtyDecrease = document.getElementById('qty-decrease');
        const qtyIncrease = document.getElementById('qty-increase');
        const previewQty = document.getElementById('preview-qty');
        const quantityInput = document.getElementById('cart-quantity');
        const addonOptions = document.querySelectorAll('.addon-option');
        const summaryAddons = document.getElementById('summary-addons');
        const summaryTotal = document.getElementById('summary-total');
        const addToCartButton = document.getElementById('add-to-cart');
        let quantity = 1;

        function formatRupiah(value) {
            return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function recalcTotal() {
            const basePrice = Number(productData?.dataset.price || 0);
            const addonTotal = Array.from(addonOptions).reduce((sum, checkbox) => {
                return checkbox.checked ? sum + Number(checkbox.dataset.price) : sum;
            }, 0);
            const total = (basePrice + addonTotal) * quantity + 10000;

            if (summaryAddons) {
                summaryAddons.textContent = formatRupiah(addonTotal * quantity);
            }
            if (summaryTotal) {
                summaryTotal.textContent = formatRupiah(total);
            }
        }

        if (qtyDecrease && qtyCount) {
            qtyDecrease.addEventListener('click', function() {
                if (quantity > 1) {
                    quantity -= 1;
                    qtyCount.textContent = quantity;
                    previewQty.textContent = quantity;
                    quantityInput.value = quantity;
                    recalcTotal();
                }
            });
        }

        if (qtyIncrease && qtyCount) {
            qtyIncrease.addEventListener('click', function() {
                quantity += 1;
                qtyCount.textContent = quantity;
                previewQty.textContent = quantity;
                quantityInput.value = quantity;
                recalcTotal();
            });
        }

        addonOptions.forEach(option => {
            option.addEventListener('change', recalcTotal);
        });

        if (addToCartButton) {
            addToCartButton.addEventListener('click', function(event) {
                event.preventDefault();

                const selectedAddons = Array.from(addonOptions)
                    .filter(option => option.checked)
                    .map(option => ({ name: option.value, price: Number(option.dataset.price) }));

                const storageKey = 'shokux-cart';
                let localCart = [];
                try {
                    localCart = JSON.parse(localStorage.getItem(storageKey) || '[]');
                } catch (err) {
                    localCart = [];
                }

                const itemId = Number(productData?.dataset.id || 0);
                const existingItem = localCart.find(item => item.id === itemId);

                if (existingItem) {
                    existingItem.quantity += quantity;
                    existingItem.addons = selectedAddons;
                    existingItem.slug = productData?.dataset.slug || existingItem.slug;
                    existingItem.title = productData?.dataset.title || existingItem.title;
                    existingItem.price = Number(productData?.dataset.price || existingItem.price);
                } else {
                    localCart.push({
                        id: itemId,
                        slug: productData?.dataset.slug || '',
                        title: productData?.dataset.title || '',
                        price: Number(productData?.dataset.price || 0),
                        quantity: quantity,
                        addons: selectedAddons,
                    });
                }

                localStorage.setItem(storageKey, JSON.stringify(localCart));

                const form = document.getElementById('cart-add-form');
                if (form) {
                    form.submit();
                } else {
                    alert('Menu berhasil ditambahkan ke keranjang.');
                }
            });
        }

        if (detailImage && productData?.dataset.image) {
            detailImage.style.backgroundImage = "url('" + productData.dataset.image + "')";
        }

        recalcTotal();
    });
</script>
@endpush