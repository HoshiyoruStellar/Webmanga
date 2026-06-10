@extends('v_layouts.app')

@section('title', 'Edit Pesanan #' . $order->id)

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2>✏️ Edit Pesanan #{{ $order->id }}</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('backend.order.show', $order) }}" class="btn btn-outline-secondary">← Kembali</a>
        </div>
    </div>

    <div class="row gx-4">
        <div class="col-lg-8">
            <div class="card rounded-4 shadow-sm p-4">
                <form action="{{ route('backend.order.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="status" class="form-label fw-bold">Status Pesanan</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" style="border-radius: 8px; padding: 10px;">
                            <option value="">-- Pilih Status --</option>
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>✓ Confirmed</option>
                            <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>👨‍🍳 Preparing</option>
                            <option value="on_the_way" {{ $order->status === 'on_the_way' ? 'selected' : '' }}>🚚 On The Way</option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>📦 Delivered</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-3">✓ Simpan Perubahan</button>
                        <a href="{{ route('backend.order.show', $order) }}" class="btn btn-outline-secondary btn-lg rounded-3">Batal</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card rounded-4 shadow-sm p-4" style="background: #f8f8f8;">
                <h5 class="mb-3">📋 Status Reference</h5>
                <ul class="small mb-0">
                    <li><strong>Pending:</strong> Pesanan baru, belum diconfirm</li>
                    <li><strong>Confirmed:</strong> Pesanan disetujui oleh admin</li>
                    <li><strong>Preparing:</strong> Makanan sedang disiapkan</li>
                    <li><strong>On The Way:</strong> Pesanan dalam perjalanan</li>
                    <li><strong>Delivered:</strong> Pesanan sudah tiba</li>
                    <li><strong>Cancelled:</strong> Pesanan dibatalkan</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
