<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        $cart = is_array($cart) ? array_values($cart) : [];

        if (empty($cart)) {
            return redirect()->route('v1.shop')->with('error', 'Keranjang kosong');
        }

        $subtotal = collect($cart)->reduce(function ($carry, $item) {
            return $carry + ((float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 1));
        }, 0);

        return view('checkout', compact('cart', 'subtotal'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:25',
            'location' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500',
            'cart_json' => 'required|json',
            'total_price' => 'required|numeric',
        ]);

        try {
            $cart = json_decode($request->input('cart_json'), true);
            
            if (!is_array($cart) || empty($cart)) {
                return back()->withErrors(['cart' => 'Keranjang kosong']);
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'phone' => $request->input('phone'),
                'location' => $request->input('location'),
                'notes' => $request->input('notes'),
                'cart' => $cart,
                'status' => 'pending',
                'total' => (int) $request->input('total_price'),
            ]);

            session()->forget('cart');

            return redirect()->route('checkout')->with('checkout_success', 'Pesanan #' . $order->id . ' berhasil dikirim! Tim kami akan menghubungi WA ' . $order->phone . ' segera.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal membuat pesanan: ' . $e->getMessage()]);
        }
    }

    public function promo()
    {
        return view('customer.promo');
    }

    public function orderHistory()
    {
        $user = auth()->user();
        $orders = [];
        $totalSpent = 0;
        $totalOrders = 0;
        $processingOrders = 0;

        if ($user) {
            $orders = Order::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            $totalOrders = $orders->count();
            $totalSpent = $orders->sum('total');
            $processingOrders = $orders->whereIn('status', ['pending', 'confirmed', 'preparing', 'on_the_way'])->count();
        }

        return view('customer.order_history', compact('orders', 'totalSpent', 'totalOrders', 'processingOrders'));
    }

    private function calculateOrderTotal(array $cart): int
    {
        $subtotal = 0;
        foreach ($cart as $item) {
            $itemTotal = ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
            if (!empty($item['addons']) && is_array($item['addons'])) {
                foreach ($item['addons'] as $addon) {
                    $itemTotal += $addon['price'] ?? 0;
                }
            }
            $subtotal += $itemTotal;
        }
        return $subtotal;
    }
}
