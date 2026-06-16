@extends('v_layouts.app')

@section('title', 'Home - ShokuX Japanese Kitchen')

@section('content')
<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <div class="hero-box p-5 rounded-4 shadow-sm" style="background: #d7263d; color: #fff;">
                <h1 class="display-5 fw-bold mb-3">Selamat datang di restoran Jepang modern kami.</h1>
                <p class="lead mb-4">Nikmati ramen, sushi, dan minuman segar yang diracik dengan cita rasa otentik dan cepat saji.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('v1.shop') }}" class="btn btn-light btn-lg">Lihat Menu</a>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Masuk Pelanggan</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg">Daftar Pelanggan</a>
                    @endguest
                    @auth
                        <a href="{{ route('order.history') }}" class="btn btn-outline-light btn-lg">Riwayat Pesanan</a>
                        <span class="btn btn-light btn-lg disabled">Halo, {{ auth()->user()->nama }}</span>
                    @endauth
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="hero-illustration rounded-4 shadow-lg d-flex align-items-center justify-content-center" style="min-height: 420px; background: linear-gradient(135deg, rgba(255,255,255,0.12), rgba(255,255,255,0.06));">
                <div style="text-align: center; color: #fff;">
                    <div class="fs-1 fw-bold mb-3">🍣</div>
                    <p class="mb-0" style="font-size: 1.1rem;">Ramen, sushi, dan minuman segar siap dipesan.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-4 mb-4">
            <div class="feature-card p-4 rounded-4 shadow-sm h-100" style="background: #fff;">
                <h4>Home</h4>
                <p>Halaman utama berisi penawaran dan bagian promo. Ini berbeda dari halaman Menu.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="feature-card p-4 rounded-4 shadow-sm h-100" style="background: #fff;">
                <h4>Menu</h4>
                <p>Halaman Menu adalah tempat pelanggan memilih makanan, melihat daftar produk, dan memesan.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="feature-card p-4 rounded-4 shadow-sm h-100" style="background: #fff;">
                <h4>Login</h4>
                <p>Promo & Order History hanya tersedia setelah pelanggan masuk.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .hero-box h1 {
        line-height: 1.1;
    }

    .feature-card h4 {
        margin-bottom: 1rem;
    }
</style>
@endpush
