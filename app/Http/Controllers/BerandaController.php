<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function berandaBackend()
    {
        // Check: Hanya admin (role='1') yang bisa akses dashboard
        if (auth()->user()->role !== '1') {
            return abort(403, 'Akses ditolak. Hanya admin yang bisa akses dashboard.');
        }

        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total');
        $pendingOrders = Order::where('status', 'pending')->count();
        
        $recentOrders = Order::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $dashboard = [
            'totalUsers' => 128,
            'totalOrders' => $totalOrders,
            'totalRevenue' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'),
            'totalProducts' => 6,
            'pendingOrders' => $pendingOrders,
        ];

        return view('backend.v_beranda.index', compact('dashboard', 'recentOrders'));
    }

    public function cetakLaporan()
    {
        $orders = Order::whereIn('status', ['delivered', 'completed', 'settled'])
            ->orderBy('created_at', 'desc')
            ->get();

        $grandTotal = $orders->sum('total_price');

        return view('backend.v_beranda.cetak', compact('orders', 'grandTotal'));
    }

    public function updateOrderStatus(Request $request, $orderId)
    {
        // Check: Hanya admin yang bisa update status
        if (auth()->user()->role !== '1') {
            return abort(403, 'Akses ditolak. Hanya admin yang bisa mengubah status pesanan.');
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,on_the_way,delivered,cancelled',
        ]);

        try {
            $order = Order::findOrFail($orderId);
            $order->update(['status' => $request->status]);

            return back()->with('success', 'Status pesanan #' . $orderId . ' berhasil diubah menjadi: ' . $request->status);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal mengubah status: ' . $e->getMessage()]);
        }
    }
}