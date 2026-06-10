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
                        <label for="table_number" class="form-label fw-bold">Nomor Meja (Opsional)</label>
                        <input type="text" class="form-control" id="table_number" name="table_number" placeholder="Contoh: 12" value="{{ old('table_number') }}">
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="form-label fw-bold">Nomor WhatsApp <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">🇮🇩 +62</span>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="812 xxxx xxxx" value="{{ old('phone') }}" required>
                        </div>
                        <small class="text-muted">Nomor ini akan digunakan untuk konfirmasi pesanan</small>
                    </div>

                    <!-- Google Maps Location Picker -->
                    <div class="mb-4">
                        <label for="location" class="form-label fw-bold">Lokasi Pengiriman <span class="text-danger">*</span></label>
                        <div id="checkout-map" style="width: 100%; height: 300px; border-radius: 12px; margin-bottom: 1rem; border: 1px solid #ddd;"></div>
                        <input type="text" class="form-control" id="location" name="location" placeholder="Alamat akan terisi otomatis dari map..." value="{{ old('location') }}" required readonly style="border-radius: 12px;">
                        <small class="text-muted">Klik pada map untuk memilih lokasi pengiriman</small>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-bold">Catatan Pesanan (Opsional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Misal: jangan terlalu pedas, tanpa bawang, dll." style="border-radius: 12px;">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-danger btn-lg w-100 rounded-3" id="submit-btn">✓ Konfirmasi & Kirim Pesanan</button>
                </form>
            </div>

            <!-- Important Information -->
            <div class="card rounded-4 shadow-sm p-4" style="background: #f8f8f8;">
                <h5 class="mb-3">ℹ️ Informasi Penting</h5>
                <ul class="small mb-0">
                    <li>✓ Tim kami akan menghubungi Anda via WhatsApp untuk konfirmasi pesanan</li>
                    <li>✓ Waktu pengiriman: 30-60 menit setelah konfirmasi</li>
                    <li>✓ Pembayaran dilakukan saat pesanan tiba (Cash on Delivery)</li>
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

    // ============= Map Initialization =============
    let map, marker, selectedLocation;

    function initMap() {
        // Default to Bandung
        const defaultLat = -6.9271;
        const defaultLng = 107.6062;

        map = L.map('checkout-map').setView([defaultLat, defaultLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);

        marker = L.marker([defaultLat, defaultLng]).addTo(map);
        selectedLocation = { lat: defaultLat, lng: defaultLng, address: 'Bandung, Indonesia' };
        locationInput.value = selectedLocation.address;

        // Click to add marker
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;

            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lng]).addTo(map);

            selectedLocation = { lat: lat, lng: lng };
            
            // Reverse geocoding (simple fallback)
            locationInput.value = `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
        });
    }

    // ============= Form Submission =============
    document.getElementById('checkout-form').addEventListener('submit', function(e) {
        e.preventDefault();

        if (cart.length === 0) {
            alert('Keranjang kosong!');
            return;
        }

        const cartData = cart.map(item => ({
            id: item.id,
            slug: item.slug,
            title: item.title,
            price: item.price,
            quantity: item.quantity,
            addons: item.addons || [],
        }));

        cartJsonInput.value = JSON.stringify(cartData);

        document.getElementById('submit-btn').disabled = true;
        document.getElementById('submit-btn').textContent = '⏳ Mengirim...';

        this.submit();
    });

    // ============= Initialization =============
    window.addEventListener('DOMContentLoaded', function() {
        initMap();
        attachAddonListeners();
        renderSummary();

        if (checkoutSuccess) {
            localStorage.removeItem('shokux-cart');
        }
    });
</script>
@endpush

