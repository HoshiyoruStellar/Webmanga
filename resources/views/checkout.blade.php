@extends('v_layouts.app')

@section('title', 'Checkout - ShokuX')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">🛒 Checkout Pesanan</h2>

    @if(session('checkout_success'))
        <div class="alert alert-success rounded-4 mb-4">
            <h5>✓ Pesanan Berhasil Dikirim!</h5>
            <p class="mb-0">{{ session('checkout_success') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 mb-4">
            <h5>⚠️ Error</h5>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row gx-4">
        <!-- Form & Customization -->
        <div class="col-lg-8">
            <!-- Cart Items with Add-ons Customization -->
            <div class="card rounded-4 shadow-sm p-4 mb-4">
                <h4 class="mb-4">📝 Sesuaikan Pesanan Anda</h4>
                
                <div id="checkout-customization-container" style="max-height: 400px; overflow-y: auto;">
                    @if(count($cart ?? []) === 0)
                        <div class="alert alert-warning">Keranjang kosong. Silakan kembali ke menu.</div>
                    @else
                        @foreach($cart as $index => $item)
                            @php
                                $itemTitle = strtolower($item['title'] ?? '');
                                $isFood = \Illuminate\Support\Str::contains($itemTitle, ['ramen', 'sushi', 'paitan', 'donburi', 'udon', 'noodle']);
                                $selectedAddons = collect($item['addons'] ?? [])->pluck('name')->all();
                            @endphp
                            <div class="mb-4 p-3 rounded-3" style="background: #f8f8f8; border-left: 4px solid #d7263d;">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="mb-1">{{ $item['title'] }} <span class="badge bg-secondary">x{{ $item['quantity'] }}</span></h5>
                                        <small class="text-muted">Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }} / item</small>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Add-ons (Opsional)</label>
                                    <div class="row g-2">
                                        @if($isFood)
                                            @php
                                                $addons = [
                                                    ['name' => 'Onsen Egg', 'price' => 8000],
                                                    ['name' => 'Karage', 'price' => 15000],
                                                    ['name' => 'Wakame', 'price' => 6000],
                                                    ['name' => 'Gyoza', 'price' => 18000],
                                                ];
                                            @endphp
                                        @else
                                            @php
                                                $addons = [
                                                    ['name' => 'Less Ice', 'price' => 0],
                                                    ['name' => 'Normal Ice', 'price' => 0],
                                                    ['name' => 'Extra Shot Espresso', 'price' => 5000],
                                                    ['name' => 'Boba', 'price' => 4000],
                                                ];
                                            @endphp
                                        @endif

                                        @foreach($addons as $addonIndex => $addon)
                                            <div class="col-md-6">
                                                <label class="form-check">
                                                    <input type="checkbox"
                                                           class="form-check-input addon-check"
                                                           name="addons[{{ $item['id'] }}][]"
                                                           value="{{ $addon['name'] }}"
                                                           data-item="{{ $index }}"
                                                           data-addon="{{ $addonIndex }}"
                                                           data-price="{{ $addon['price'] }}"
                                                           {{ in_array($addon['name'], $selectedAddons) ? 'checked' : '' }}>
                                                    <span class="form-check-label">
                                                        {{ $addon['name'] }} <strong>+Rp {{ number_format($addon['price'], 0, ',', '.') }}</strong>
                                                    </span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label fw-bold">Catatan Item (Opsional)</label>
                                    <input type="text" class="form-control item-note" data-item="{{ $index }}" placeholder="Misal: kurang pedas, tanpa nori, dll." style="border-radius: 8px;">
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Delivery Information -->
            <div class="card rounded-4 shadow-sm p-4 mb-4">
                <h4 class="mb-3">📍 Informasi Pengiriman</h4>

                <form id="checkout-form" action="{{ route('v1.checkout.process') }}" method="POST">
                    @csrf
                    <input type="hidden" id="cart_json_input" name="cart_json" value="">
                    <input type="hidden" id="hidden-total" name="total_price" value="{{ number_format(($subtotal ?? 0) + 10000, 0, '', '') }}">

                    <div class="mb-4">
                        <label for="customer_name" class="form-label fw-bold">Nama Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Nama lengkap" value="{{ old('customer_name') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Tipe Pesanan</label>
                        <div class="d-flex flex-wrap gap-3 mt-2">
                            <label class="form-check-label border rounded-3 p-3" style="cursor:pointer; background:#fff; min-width:180px;">
                                <input class="form-check-input me-2" type="radio" name="order_type" value="dine_in" checked>
                                <strong>Dine In</strong><br>
                                <small class="text-muted">Makan di tempat, pilih nomor meja.</small>
                            </label>
                            <label class="form-check-label border rounded-3 p-3" style="cursor:pointer; background:#fff; min-width:180px;">
                                <input class="form-check-input me-2" type="radio" name="order_type" value="delivery">
                                <strong>Delivery</strong><br>
                                <small class="text-muted">Pesan antar ke alamat Anda.</small>
                            </label>
                        </div>
                    </div>

                    <div class="mb-4" id="dine-in-fields">
                        <label for="table_number" class="form-label fw-bold">Nomor Meja <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="table_number" name="table_number" placeholder="Contoh: 12" value="{{ old('table_number') }}" required>
                        <small class="text-muted">Wajib diisi untuk pesanan makan di tempat.</small>
                    </div>

                    <div id="delivery-fields" style="display:none;">
                        <div class="mb-4">
                            <label for="phone" class="form-label fw-bold">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">🇮🇩 +62</span>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="812 xxxx xxxx" value="{{ old('phone') }}">
                            </div>
                            <small class="text-muted">Nomor ini akan digunakan untuk konfirmasi pesanan.</small>
                        </div>

                        <div class="mb-4">
                            <label for="location" class="form-label fw-bold">Alamat Pengiriman <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="location" name="location" placeholder="Contoh: Jl. Merdeka No. 10, Bandung" value="{{ old('location') }}" style="border-radius: 12px;">
                            <small class="text-muted">Isi alamat lengkap untuk pengiriman.</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-bold">Catatan Pesanan (Opsional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Misal: jangan terlalu pedas, tanpa bawang, dll." style="border-radius: 12px;">{{ old('notes') }}</textarea>
                    </div>

                    <button type="button" class="btn btn-danger btn-lg w-100 rounded-3" id="submit-btn" onclick="openQrisModal()">✓ Konfirmasi & Kirim Pesanan</button>
                </form>
            </div>

            <!-- Important Information -->
            <div class="card rounded-4 shadow-sm p-4" style="background: #f8f8f8;">
                <h5 class="mb-3">ℹ️ Informasi Penting</h5>
                <ul class="small mb-0">
                    <li>✓ Tim kami akan menghubungi Anda via WhatsApp untuk konfirmasi pesanan</li>
                    <li>✓ Waktu pengiriman: 30-60 menit setelah konfirmasi</li>
                    <li>✓ Pembayaran didukung oleh QRIS (Gopay, OVO, Dana, Shopeepay).</li>
                    <li>✓ Pesanan tidak dapat dibatalkan setelah dikonfirmasi oleh admin</li>
                </ul>
            </div>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="col-lg-4">
            <div class="card rounded-4 shadow-sm p-4 position-sticky" style="top: 20px;">
                <h4 class="mb-3">📦 Ringkasan Pesanan</h4>
                
                <div id="checkout-summary-items" style="max-height: 250px; overflow-y: auto; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #eee;">
                    @if(count($cart ?? []) === 0)
                        <div class="text-muted text-center py-3"><small>Keranjang kosong</small></div>
                    @else
                        @foreach($cart as $item)
                            @php
                                $itemTotal = ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
                                $addons = $item['addons'] ?? [];
                                $addonNames = is_array($addons) ? collect($addons)->pluck('name')->implode(', ') : '';
                            @endphp
                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <strong style="font-size: 0.9rem;">{{ $item['title'] }}</strong>
                                    <strong>{{ 'Rp ' . number_format($itemTotal, 0, ',', '.') }}</strong>
                                </div>
                                <small class="text-muted d-block">x{{ $item['quantity'] }}</small>
                                @if(!empty($addonNames))
                                    <small class="text-muted d-block" style="margin-left: 10px; font-style: italic;">
                                        + {{ $addonNames }}
                                    </small>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <strong id="checkout-subtotal">Rp {{ number_format($subtotal ?? 0, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Biaya Antar</span>
                        <strong>Rp 10.000</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total Pembayaran</span>
                        <strong class="text-danger" id="checkout-total">Rp {{ number_format(($subtotal ?? 0) + 10000, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <a href="{{ route('v1.shop') }}" class="btn btn-outline-secondary w-100 rounded-3 mt-3">← Kembali ke Menu</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div id="qris-modal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.72); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="width:100%; max-width:430px; background:#fff; border-radius:24px; box-shadow:0 20px 45px rgba(0,0,0,0.25); overflow:hidden;">
        <div style="background:linear-gradient(135deg,#d7263d,#f87171); color:#fff; padding:18px 20px;">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h4 class="mb-1" style="font-size:1.05rem; font-weight:700;">Scan QRIS Untuk Membayar</h4>
                    <p class="mb-0" style="font-size:0.92rem; opacity:0.95;">Bayar cepat lewat Dana, ShopeePay, Gopay, OVO</p>
                </div>
                <button type="button" onclick="closeQrisModal()" style="border:none; background:transparent; color:#fff; font-size:1.2rem; line-height:1;">×</button>
            </div>
        </div>
        <div style="padding:18px 18px 14px; text-align:center;">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=SHOKUX-DUMMY-QRIS" alt="QRIS Dummy" style="width:220px; height:220px; border-radius:16px; border:1px solid #e5e7eb; background:#fff; padding:8px;">
            <div style="margin-top:12px; display:flex; justify-content:center; gap:8px; flex-wrap:wrap;">
                <span style="background:#fff1f2; color:#be123c; border:1px solid #fecdd3; padding:6px 10px; border-radius:999px; font-size:0.8rem; font-weight:600;">Dana</span>
                <span style="background:#ecfeff; color:#0f766e; border:1px solid #a5f3fc; padding:6px 10px; border-radius:999px; font-size:0.8rem; font-weight:600;">ShopeePay</span>
                <span style="background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; padding:6px 10px; border-radius:999px; font-size:0.8rem; font-weight:600;">Gopay</span>
                <span style="background:#f5f3ff; color:#6d28d9; border:1px solid #ddd6fe; padding:6px 10px; border-radius:999px; font-size:0.8rem; font-weight:600;">OVO</span>
            </div>
            <p class="text-muted mb-3 mt-3" style="font-size:0.92rem;">Setelah transfer selesai, klik tombol di bawah untuk melanjutkan pesanan.</p>
            <button type="button" class="btn btn-success btn-lg w-100 rounded-3" onclick="submitCheckoutForm()">Saya Sudah Bayar</button>
        </div>
    </div>
</div>

<script>
    // ============= Data & Constants =============
    const STORAGE_KEY = 'shokux-cart';
    const cart = JSON.parse('{!! addslashes(json_encode($cart ?? [])) !!}'); // only session cart data, not all products
    const deliveryFee = 10000;
    const locationInput = document.getElementById('location');
    const cartJsonInput = document.getElementById('cart_json_input');
    const checkoutSuccess = "{{ session('checkout_success') }}" === 'true';

    const savedLocalCart = localStorage.getItem(STORAGE_KEY);
    if (cart.length === 0 && savedLocalCart) {
        try {
            const parsedCart = JSON.parse(savedLocalCart);
            if (Array.isArray(parsedCart)) {
                cart.push(...parsedCart);
            }
        } catch (error) {
            localStorage.removeItem(STORAGE_KEY);
        }
    }

    // ============= Helper Functions =============
    function formatRupiah(value) {
        return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function calculateItemTotal(item) {
        let total = (item.price || 0) * (item.quantity || 1);
        if (item.addons && Array.isArray(item.addons)) {
            item.addons.forEach(addon => {
                total += addon.price || 0;
            });
        }
        return total;
    }

    function calculateTotalWithAddons() {
        let subtotal = 0;
        cart.forEach(item => {
            subtotal += calculateItemTotal(item);
        });
        return subtotal;
    }

    // ============= Render Summary =============
    function renderSummary() {
        const container = document.getElementById('checkout-summary-items');
        container.innerHTML = '';

        if (cart.length === 0) {
            container.innerHTML = '<div class="text-muted text-center py-3"><small>Keranjang kosong</small></div>';
            document.getElementById('checkout-subtotal').textContent = formatRupiah(0);
            document.getElementById('checkout-total').textContent = formatRupiah(deliveryFee);
            return;
        }

        cart.forEach((item, index) => {
            const itemTotal = calculateItemTotal(item);
            const html = `
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <strong style="font-size: 0.9rem;">${item.title}</strong>
                        <strong>${formatRupiah(itemTotal)}</strong>
                    </div>
                    <small class="text-muted d-block">x${item.quantity}</small>
                    ${item.addons && item.addons.length > 0 ? `
                        <small class="text-muted d-block" style="margin-left: 10px; font-style: italic;">
                            + ${item.addons.map(a => a.name).join(', ')}
                        </small>
                    ` : ''}
                </div>
            `;
            container.innerHTML += html;
        });

        const subtotal = calculateTotalWithAddons();
        document.getElementById('checkout-subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('checkout-total').textContent = formatRupiah(subtotal + deliveryFee);
    }

    function updateTotalDisplay() {
        const subtotal = calculateTotalWithAddons();
        const total = subtotal + deliveryFee;
        document.getElementById('checkout-subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('checkout-total').textContent = formatRupiah(total);
        document.getElementById('hidden-total').value = total; // Update hidden input
    }

    // ============= Add-on Listeners =============
    function attachAddonListeners() {
        document.querySelectorAll('.addon-check').forEach(checkbox => {
            checkbox.addEventListener('change', updateAddons);
        });
    }

    function getAvailableAddons(item) {
        const title = (item.title || '').toLowerCase();
        if (title.includes('ramen') || title.includes('sushi') || title.includes('paitan') ||title.includes('donburi') || title.includes('udon') || title.includes('noodle') || title.includes('roll') || title.includes('tuna') || title.includes('salmon') || title.includes('katsu')) {
            return [
                { name: 'Onsen Egg', price: 8000 },
                { name: 'Karage', price: 15000 },
                { name: 'Wakame', price: 6000 },
                { name: 'Gyoza', price: 18000 },
            ];
        }
        return [
            { name: 'Less Ice', price: 0 },
            { name: 'Normal Ice', price: 0 },
            { name: 'Extra Shot Espresso', price: 5000 },
            { name: 'Boba', price: 4000 },
        ];
    }

    function updateAddons(e) {
        const itemIndex = parseInt(e.target.dataset.item);
        const addonIndex = parseInt(e.target.dataset.addon);
        const availableAddons = getAvailableAddons(cart[itemIndex]);
        const addon = availableAddons[addonIndex];

        if (e.target.checked) {
            if (!cart[itemIndex].addons) cart[itemIndex].addons = [];
            if (!cart[itemIndex].addons.some(a => a.name === addon.name)) {
                cart[itemIndex].addons.push(addon);
            }
        } else {
            cart[itemIndex].addons = cart[itemIndex].addons.filter(a => a.name !== addon.name);
        }

        renderSummary();
        updateTotalDisplay(); // Live calculation
    }

    function toggleOrderMode() {
        const orderType = document.querySelector('input[name="order_type"]:checked')?.value || 'dine_in';
        const dineInFields = document.getElementById('dine-in-fields');
        const deliveryFields = document.getElementById('delivery-fields');
        const tableInput = document.getElementById('table_number');
        const phoneInput = document.getElementById('phone');
        const locationInput = document.getElementById('location');

        if (orderType === 'dine_in') {
            dineInFields.style.display = 'block';
            deliveryFields.style.display = 'none';
            tableInput.required = true;
            phoneInput.required = false;
            locationInput.required = false;
        } else {
            dineInFields.style.display = 'none';
            deliveryFields.style.display = 'block';
            tableInput.required = false;
            phoneInput.required = true;
            locationInput.required = true;
        }
    }

    function openQrisModal() {
        const form = document.getElementById('checkout-form');
        if (form.reportValidity()) {
            document.getElementById('qris-modal').style.display = 'flex';
        }
    }

    function closeQrisModal() {
        document.getElementById('qris-modal').style.display = 'none';
    }

    function buildCartData() {
        return cart.map(item => ({
            id: item.id,
            slug: item.slug,
            title: item.title,
            price: item.price,
            quantity: item.quantity,
            addons: item.addons || [],
        }));
    }

    function populateCartJson() {
        cartJsonInput.value = JSON.stringify(buildCartData());
    }

    function submitCheckoutForm() {
        if (cart.length === 0) {
            alert('Keranjang kosong!');
            return;
        }

        populateCartJson();
        closeQrisModal();
        document.getElementById('checkout-form').submit();
    }

    // ============= Form Submission =============
    document.getElementById('checkout-form').addEventListener('submit', function(e) {
        e.preventDefault();

        if (cart.length === 0) {
            alert('Keranjang kosong!');
            return;
        }

        populateCartJson();

        document.getElementById('submit-btn').disabled = true;
        document.getElementById('submit-btn').textContent = '⏳ Mengirim...';

        this.submit();
    });

    // ============= Initialization =============
    window.addEventListener('DOMContentLoaded', function() {
        attachAddonListeners();
        renderSummary();
        toggleOrderMode();

        document.querySelectorAll('input[name="order_type"]').forEach(radio => {
            radio.addEventListener('change', toggleOrderMode);
        });

        if (checkoutSuccess) {
            localStorage.removeItem('shokux-cart');
        }
    });
</script>
@endpush

