@extends('v_layouts.app')

@section('title', 'Keranjang Saya - ShokuX')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <h2>🛒 Keranjang Saya</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('v1.shop') }}" class="btn btn-outline-secondary">← Kembali ke Menu</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4 mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(count($cart) > 0)
        <div class="card rounded-4 shadow-sm p-4 mb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Menu</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" style="width: 90px; height: 70px; object-fit: cover; border-radius: 12px;">
                                        <div>
                                            <strong>{{ $item['title'] }}</strong><br>
                                            <small class="text-muted">Rp {{ number_format($item['price'], 0, ',', '.') }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('v1.cart.update', ['id' => $item['id']]) }}" method="POST" class="d-flex justify-content-center align-items-center gap-2">
                                        @csrf
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm text-center" style="width: 70px;">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex flex-column align-items-end gap-2">
                                        <span>Rp {{ number_format(($item['price'] * $item['quantity']), 0, ',', '.') }}</span>
                                        <form action="{{ route('v1.cart.remove', ['id' => $item['id']]) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card rounded-4 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5>Total Harga</h5>
                    <small class="text-muted">Termasuk semua item di keranjang</small>
                </div>
                <div class="fs-4 text-danger">Rp {{ number_format($total, 0, ',', '.') }}</div>
            </div>
            <div class="mt-4 text-end">
                <a href="{{ route('checkout') }}" class="btn btn-danger btn-lg rounded-3">Bayar Sekarang</a>
            </div>
        </div>
    @else
        <div class="card rounded-4 shadow-sm p-5 text-center">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🛒</div>
            <h4>Keranjang kosong</h4>
            <p class="text-muted mb-4">Tambahkan menu dari halaman shop terlebih dahulu.</p>
            <a href="{{ route('v1.shop') }}" class="btn btn-danger btn-lg">Lihat Menu</a>
        </div>
    @endif
</div>
@endsection
