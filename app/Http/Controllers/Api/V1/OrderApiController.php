<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderApiController extends Controller
{
    /**
     * Display a listing of orders (V1 - Basic)
     */
    public function index()
    {
        $orders = Order::select('id', 'phone', 'total', 'status', 'created_at')
            ->latest()
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'version' => 'v1',
            'data' => $orders,
        ]);
    }

    /**
     * Display the specified order (V1)
     */
    public function show(Order $order)
    {
        return response()->json([
            'success' => true,
            'version' => 'v1',
            'data' => $order,
        ]);
    }

    /**
     * Store a newly created order (V1)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|max:25',
            'location' => 'required|string|max:255',
            'cart' => 'required|array',
            'notes' => 'nullable|string',
        ]);

        $order = Order::create([
            'phone' => $validated['phone'],
            'location' => $validated['location'],
            'cart' => json_encode($validated['cart']),
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
            'total' => $this->calculateTotal($validated['cart']),
        ]);

        return response()->json([
            'success' => true,
            'version' => 'v1',
            'message' => 'Order created successfully',
            'data' => $order,
        ], 201);
    }

    private function calculateTotal(array $cart): int
    {
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
        }
        return $subtotal + 10000; // + delivery fee
    }
}
