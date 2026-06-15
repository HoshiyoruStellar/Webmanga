@extends('v_layouts.app')

@section('title', 'Riwayat Pesanan - ShokuX')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Riwayat Pesanan Anda</h2>

    <div class="row">
        <div class="col-lg-12">
            @if(isset($orders) && $orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Cetak</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                @php
                                    $statusColors = ['pending' => 'warning', 'confirmed' => 'info', 'preparing' => 'primary', 'on_the_way' => 'secondary', 'delivered' => 'success', 'cancelled' => 'danger'];
                                    $statusLabel = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'preparing' => 'Preparing', 'on_the_way' => 'On The Way', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
                                @endphp
                                <tr>
                                    <td><strong>#{{ $order->id }}</strong></td>
                                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }} mb-1">{{ $statusLabel[$order->status] ?? $order->status }}</span>
                                        <br>
                                        <span class="badge {{ ($order->order_type ?? 'dine_in') === 'delivery' ? 'bg-info text-dark' : 'bg-success' }}">
                                            {{ ($order->order_type ?? 'dine_in') === 'delivery' ? 'Delivery' : 'Dine In' }}
                                        </span>
                                    </td>
                                    <td><a href="{{ route('backend.order.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="card rounded-4 shadow-sm p-5 text-center">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📦</div>
                    <h4>Belum Ada Pesanan</h4>
                    <p class="text-muted mb-4">Anda belum memiliki riwayat pesanan. Mulai pesan sekarang!</p>
                    <a href="{{ route('v1.shop') }}" class="btn btn-danger btn-lg">Lihat Menu</a>
                </div>
            @endif
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card rounded-4 shadow-sm border-0">
                <div class="card-body p-4 text-center">
                    <h3 class="text-danger mb-2">{{ $totalOrders ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Pesanan</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card rounded-4 shadow-sm border-0">
                <div class="card-body p-4 text-center">
                    <h3 class="text-success mb-2">Rp {{ number_format($totalSpent ?? 0, 0, ',', '.') }}</h3>
                    <p class="text-muted mb-0">Total Pengeluaran</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card rounded-4 shadow-sm border-0">
                <div class="card-body p-4 text-center">
                    <h3 class="text-info mb-2">{{ $processingOrders ?? 0 }}</h3>
                    <p class="text-muted mb-0">Pesanan Diproses</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
