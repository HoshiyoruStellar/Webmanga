@extends('backend.v_layouts.app')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold">Admin Dashboard</h2>
            <p class="text-gray-300 mt-1">Ringkasan pesanan restoran Shoku X.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('backend.laporan.cetak') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 rounded shadow">🖨️ Cetak Laporan</a>
            <a href="{{ route('v1.shop') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded shadow">View Store</a>
        </div>
    </div>

    <div class="grid gap-4 mb-8 md:grid-cols-2 xl:grid-cols-4">
        <div class="bg-card p-5 rounded-lg shadow border border-gray-700">
            <p class="text-sm text-gray-400">Total Customers</p>
            <h3 class="text-3xl font-bold mt-2">{{ $dashboard['totalUsers'] }}</h3>
        </div>
        <div class="bg-card p-5 rounded-lg shadow border border-gray-700">
            <p class="text-sm text-gray-400">Total Orders</p>
            <h3 class="text-3xl font-bold mt-2">{{ $dashboard['totalOrders'] }}</h3>
        </div>
        <div class="bg-card p-5 rounded-lg shadow border border-gray-700">
            <p class="text-sm text-gray-400">Total Revenue</p>
            <h3 class="text-3xl font-bold mt-2">{{ $dashboard['totalRevenue'] }}</h3>
        </div>
        <div class="bg-card p-5 rounded-lg shadow border border-gray-700">
            <p class="text-sm text-gray-400">Products Available</p>
            <h3 class="text-3xl font-bold mt-2">{{ $dashboard['totalProducts'] }}</h3>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="lg:col-span-2 bg-card rounded-lg shadow border border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-700">
                <h3 class="text-lg font-semibold">Recent Orders</h3>
                <p class="text-gray-400 text-sm">Daftar pesanan terbaru pelanggan.</p>
            </div>
            <div class="p-4 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b border-gray-700 text-gray-400 uppercase text-xs">
                        <tr>
                            <th class="py-3">ORDER ID</th>
                            <th class="py-3">PELANGGAN & MEJA</th>
                            <th class="py-3">TOTAL HARGA</th>
                            <th class="py-3">STATUS</th>
                            <th class="py-3">WAKTU</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr class="border-b border-gray-700 hover:bg-white/5">
                                <td class="py-3 text-gray-200">#{{ $order->id ?? '-' }}</td>
                                <td class="py-3 text-gray-200">
                                    @if(($order->order_type ?? 'dine_in') === 'delivery')
                                        <div class="font-semibold text-rose-200">[Delivery] {{ $order->customer_name ?? 'Tanpa Nama' }}</div>
                                        <div class="text-xs text-gray-400">WA: {{ $order->phone ?? '-' }}</div>
                                        <div class="text-xs text-gray-400">Alamat: {{ $order->location ?? '-' }}</div>
                                    @else
                                        <div class="font-semibold text-emerald-200">[Dine In] {{ $order->customer_name ?? 'Tanpa Nama' }}</div>
                                        <div class="text-xs text-gray-400">Meja: {{ $order->table_number ?? '-' }}</div>
                                    @endif
                                </td>
                                <td class="py-3 text-gray-200">Rp {{ number_format((float)($order->total_price ?? $order->total ?? 0), 0, ',', '.') }}</td>
                                <td class="py-3">
                                    <form action="{{ url('backend/order/update-status', $order->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="bg-gray-800 text-white rounded p-1 text-sm border border-gray-700 cursor-pointer">
                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                            <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                                            <option value="on_the_way" {{ $order->status == 'on_the_way' ? 'selected' : '' }}>On The Way</option>
                                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-sm text-gray-400">{{ $order->created_at ? $order->created_at->format('d M Y H:i') : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-card rounded-lg shadow border border-gray-700 p-5">
            <h3 class="text-lg font-semibold mb-4">Today Summary</h3>
            <div class="space-y-4 text-sm text-gray-300">
                <div class="flex justify-between">
                    <span>New Orders</span>
                    <strong>8</strong>
                </div>
                <div class="flex justify-between">
                    <span>Conversion Rate</span>
                    <strong>12%</strong>
                </div>
                <div class="flex justify-between">
                    <span>Pending Payments</span>
                    <strong>3</strong>
                </div>
                <div class="flex justify-between">
                    <span>Support Tickets</span>
                    <strong>2</strong>
                </div>
            </div>
        </div>
    </div>
@endsection