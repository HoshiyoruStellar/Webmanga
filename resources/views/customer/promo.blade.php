@extends('v_layouts.app')

@section('title', 'Promo & Kode - ShokuX')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-4">Promo & Kode Diskon Aktif</h2>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card rounded-4 shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <div style="background: #d7263d; color: #fff; padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; text-align: center;">
                                <h3 class="mb-0" style="font-size: 1.8rem; letter-spacing: 2px;">SHOKU10</h3>
                            </div>
                            <h5>Diskon 10% Pesanan Pertama</h5>
                            <p class="text-muted mb-3">Dapatkan potongan harga 10% untuk pemesanan pertama Anda di ShokuX.</p>
                            <p class="text-sm"><strong>Berlaku hingga:</strong> 31 Mei 2026</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card rounded-4 shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <div style="background: #1f8a3a; color: #fff; padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; text-align: center;">
                                <h3 class="mb-0" style="font-size: 1.8rem; letter-spacing: 2px;">FREEDEL</h3>
                            </div>
                            <h5>Gratis Ongkos Kirim</h5>
                            <p class="text-muted mb-3">Gratis ongkir untuk pemesanan minimal Rp 120.000 ke seluruh area pengiriman.</p>
                            <p class="text-sm"><strong>Berlaku hingga:</strong> 30 Juni 2026</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card rounded-4 shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <div style="background: #ff6b35; color: #fff; padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; text-align: center;">
                                <h3 class="mb-0" style="font-size: 1.8rem; letter-spacing: 2px;">RAMEN20</h3>
                            </div>
                            <h5>Potongan Rp 20.000 Menu Ramen</h5>
                            <p class="text-muted mb-3">Nikmati potongan Rp 20.000 untuk semua menu ramen pilihan.</p>
                            <p class="text-sm"><strong>Berlaku hingga:</strong> 15 Juni 2026</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card rounded-4 shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <div style="background: #6c63ff; color: #fff; padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; text-align: center;">
                                <h3 class="mb-0" style="font-size: 1.8rem; letter-spacing: 2px;">SUSHI15</h3>
                            </div>
                            <h5>Diskon 15% Menu Sushi</h5>
                            <p class="text-muted mb-3">Hemat hingga 15% untuk semua pilihan sushi premium kami.</p>
                            <p class="text-sm"><strong>Berlaku hingga:</strong> 22 Juni 2026</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card rounded-4 shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="mb-3">Cara Menggunakan Kode</h5>
                    <ol class="small">
                        <li>Pilih menu di halaman <strong>Menu</strong></li>
                        <li>Tambahkan item ke keranjang</li>
                        <li>Klik <strong>Bayar Sekarang</strong></li>
                        <li>Masukkan kode di bagian catatan pesanan</li>
                        <li>Serahkan pesanan Anda</li>
                    </ol>
                    <p class="text-muted text-sm mt-3">Tim kami akan mengkonfirmasi diskon saat menghubungi nomor WA Anda.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
