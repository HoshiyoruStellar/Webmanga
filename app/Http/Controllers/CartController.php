<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->reduce(function ($carry, $item) {
            return $carry + (($item['price'] ?? 0) * ($item['quantity'] ?? 1));
        }, 0);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $quantity = max(1, (int) $request->input('quantity', 1));

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'slug' => $product->slug,
                'title' => $product->title,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => $quantity,
                'addons' => [],
            ];
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Item berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, string $id)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $quantity;
            session(['cart' => $cart]);

            return redirect()->back()->with('success', 'Jumlah item berhasil diperbarui.');
        }

        return redirect()->back()->with('success', 'Item tidak ditemukan di keranjang.');
    }

    public function remove(string $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
            return redirect()->back()->with('success', 'Item berhasil dihapus dari keranjang.');
        }

        return redirect()->back()->with('success', 'Item tidak ditemukan di keranjang.');
    }
}
