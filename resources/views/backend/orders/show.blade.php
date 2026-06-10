@extends('v_layouts.app')

@section('title', 'Detail Pesanan #' . $order->id)

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2>📦 Pesanan #{{ $order->id }}</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('backend.order.index') }}" class="btn btn-outline-secondary">← Daftar Pesanan</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row gx-4">
        <!-- Order Details -->
        <div class="col-lg-8">
            <div class="card rounded-4 shadow-sm p-4 mb-4">
                <h4 class="mb-3">📍 Informasi Pengiriman</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nomor WhatsApp</label>
                        <p class="form-control-static">+62{{ $order->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status</label>
                        <p class="form-control-static">
                            @php
                                $statusColors = ['pending' => 'warning', 'confirmed' => 'info', 'preparing' => 'primary', 'on_the_way' => 'secondary', 'delivered' => 'success', 'cancelled' => 'danger'];
                                $statusLabel = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'preparing' => 'Preparing', 'on_the_way' => 'On The Way', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }} fs-6">{{ $statusLabel[$order->status] ?? $order->status }}</span>
                        </p>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Lokasi Pengiriman</label>
                        <p class="form-control-static">{{ $order->location }}</p>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Catatan</label>
                        <p class="form-control-static">{{ $order->notes ?? 'Tidak ada catatan' }}</p>
                    </div>
                </div>
            </div>

            <div class="card rounded-4 shadow-sm p-4 mb-4">
                <h4 class="mb-3">🛒 Rincian Pesanan</h4>
                
                @php
                    $cart = is_array($order->cart) ? $order->cart : json_decode($order->cart, true);
                @endphp

                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Harga</th>
                                <th>Add-ons</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $item)
                                @php
                                    $addonTotal = 0;
                                    if (!empty($item['addons'])) {
                                        foreach ($item['addons'] as $addon) {
                                            $addonTotal += $addon['price'] ?? 0;
                                        }
                                    }
                                    $itemTotal = ($item['price'] * $item['quantity']) + $addonTotal;
                                @endphp
                                <tr>
                                    <td><strong>{{ $item['title'] }}</strong></td>
                                    <td class="text-end">{{ $item['quantity'] }}</td>
                                    <td class="text-end">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                    <td>
                                        @if(!empty($item['addons']))
                                            <small class="text-muted">
                                                {{ implode(', ', array_map(fn($a) => $a['name'], $item['addons'])) }}
                                            </small>
                                        @else
                                            <small class="text-muted">-</small>
                                        @endif
                                    </td>
                                    <td class="text-end"><strong>Rp {{ number_format($itemTotal, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-top pt-3">
                    <div class="row g-2">
                        <div class="col-md-6"></div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <strong>Rp {{ number_format($order->total - 10000, 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Biaya Antar</span>
                                <strong>Rp 10.000</strong>
                            </div>
                            <div class="d-flex justify-content-between fw-bold fs-5 pt-2 border-top">
                                <span>Total</span>
                                <strong class="text-danger">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card rounded-4 shadow-sm p-4">
                <h4 class="mb-3">⏰ Timeline</h4>
                <div class="small">
                    <div class="mb-3">
                        <strong>Dibuat:</strong> {{ $order->created_at->format('d M Y H:i:s') }}
                    </div>
                    <div>
                        <strong>Terakhir Update:</strong> {{ $order->updated_at->format('d M Y H:i:s') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="col-lg-4">
            <div class="card rounded-4 shadow-sm p-4">
                <h5 class="mb-3">📝 Update Status</h5>

                <form action="{{ route('backend.order.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">Status Pesanan</label>
                        <select class="form-select" id="status" name="status" style="border-radius: 8px;">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>Preparing</option>
                            <option value="on_the_way" {{ $order->status === 'on_the_way' ? 'selected' : '' }}>On The Way</option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-3">✓ Update Status</button>
                </form>

                <hr class="my-3">

                <div class="mb-3">
                    <h6 class="mb-2">🔍 Info Customer</h6>
                    <div class="small text-muted">
                        <div class="mb-2">
                            <strong>WA:</strong><br>
                            <a href="https://wa.me/62{{ ltrim($order->phone, '0') }}" target="_blank" class="text-decoration-none">
                                +62{{ $order->phone }}
                            </a>
                        </div>
                        <div>
                            <strong>Pesanan:</strong> {{ \App\Models\Order::where('phone', $order->phone)->count() }}x
                        </div>
                    </div>
                </div>

                <hr class="my-3">

                <form action="{{ route('backend.order.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3">🗑️ Hapus Pesanan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
