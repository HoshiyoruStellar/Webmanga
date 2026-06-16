<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['processCheckout']);
    }

    public function create()
    {
        return redirect()->route('backend.order.index')->with('info', 'Pembuatan pesanan backend belum tersedia. Gunakan checkout frontend.');
    }

    public function store(Request $request)
    {
        return redirect()->route('backend.order.index')->with('info', 'Pembuatan pesanan backend belum tersedia. Gunakan checkout frontend.');
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'order_type' => 'required|in:dine_in,delivery',
            'table_number' => 'required_if:order_type,dine_in|string|max:50|nullable',
            'phone' => 'required_if:order_type,delivery|string|max:25|nullable',
            'location' => 'required_if:order_type,delivery|string|max:255|nullable',
            'notes' => 'nullable|string|max:500',
            'cart_json' => 'required|json',
        ]);

        $sessionCart = session()->get('cart', []);
        $submittedCart = json_decode($request->input('cart_json'), true);
        if (!is_array($submittedCart) || empty($submittedCart)) {
            return back()->withErrors(['cart' => 'Data keranjang tidak valid.']);
        }

        if (!empty($sessionCart)) {
            $sessionItemIds = collect($sessionCart)->pluck('id')->sort()->values()->all();
            $submittedItemIds = collect($submittedCart)->pluck('id')->sort()->values()->all();
            if ($sessionItemIds !== $submittedItemIds) {
                return back()->withErrors(['cart' => 'Keranjang sesi tidak sesuai dengan checkout. Silakan muat ulang halaman.']);
            }
        }

        $totalPrice = 0;
        $phone = trim((string) $request->input('phone', ''));
        $location = trim((string) $request->input('location', ''));

        if ($phone === '') {
            $phone = '-';
        }

        if ($location === '') {
            $location = '-';
        }

        foreach ($submittedCart as $item) {
            $product = Product::find($item['id'] ?? 0);
            if (!$product) {
                return back()->withErrors(['cart' => 'Produk dalam keranjang tidak ditemukan.']);
            }

            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $itemTotal = $product->price * $qty;

            if (!empty($item['addons']) && is_array($item['addons'])) {
                foreach ($item['addons'] as $addon) {
                    $addonPrice = isset($addon['price']) ? (int) $addon['price'] : 0;
                    $itemTotal += $addonPrice;
                }
            }

            $totalPrice += $itemTotal;
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'customer_name' => $request->input('customer_name'),
            'order_type' => $request->input('order_type', 'dine_in'),
            'table_number' => $request->input('table_number'),
            'phone' => $phone,
            'location' => $location,
            'notes' => $request->input('notes'),
            'cart' => $submittedCart,
            'status' => 'pending',
            'total' => $totalPrice,
            'total_price' => $totalPrice,
        ]);

        foreach ($submittedCart as $item) {
            $product = Product::find($item['id'] ?? 0);
            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $itemSubtotal = $product->price * $qty;

            if (!empty($item['addons']) && is_array($item['addons'])) {
                foreach ($item['addons'] as $addon) {
                    $addonPrice = isset($addon['price']) ? (int) $addon['price'] : 0;
                    $itemSubtotal += $addonPrice;
                }
            }

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'qty' => $qty,
                'subtotal' => $itemSubtotal,
            ]);
        }

        session()->forget('cart');

        return redirect()->route('checkout')->with('checkout_success', 'Pesanan #' . $order->id . ' berhasil diproses. Terima kasih!');
    }

    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->paginate(15);
        return view('backend.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        return view('backend.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('backend.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,on_the_way,delivered,cancelled',
            'notes' => 'nullable|string|max:500',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('backend.order.show', $order)->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('backend.order.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
