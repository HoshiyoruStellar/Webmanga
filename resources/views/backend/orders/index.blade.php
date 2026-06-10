@extends('v_layouts.app')

@section('title', 'Daftar Pesanan - Backend')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col">
            <h2>📋 Daftar Pesanan</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('backend.beranda') }}" class="btn btn-outline-secondary">← Kembali</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Nama / WA</th>
                        <th>Lokasi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>
                                <div class="small">
                                    <div>{{ substr($order->phone, 0, 5) }}***{{ substr($order->phone, -4) }}</div>
                                </div>
                            </td>
                            <td>
                                <small class="text-muted" title="{{ $order->location }}">
                                    {{ substr($order->location, 0, 30) }}...
                                </small>
                            </td>
                            <td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'confirmed' => 'info',
                                        'preparing' => 'primary',
                                        'on_the_way' => 'secondary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                    ];
                                    $statusLabel = [
                                        'pending' => 'Pending',
                                        'confirmed' => 'Confirmed',
                                        'preparing' => 'Preparing',
                                        'on_the_way' => 'On The Way',
                                        'delivered' => 'Delivered',
                                        'cancelled' => 'Cancelled',
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                    {{ $statusLabel[$order->status] ?? $order->status }}
                                </span>
                            </td>
                            <td><small>{{ $order->created_at->format('d M Y H:i') }}</small></td>
                            <td>
                                <a href="{{ route('backend.order.show', $order) }}" class="btn btn-sm btn-outline-primary" title="View">👁️</a>
                                <a href="{{ route('backend.order.edit', $order) }}" class="btn btn-sm btn-outline-warning" title="Edit">✏️</a>
                                <form action="{{ route('backend.order.destroy', $order) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus pesanan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada pesanan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders->hasPages())
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
