<?php

namespace App\Http\Controllers\Api\V2;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderApiController extends Controller
{
    /**
     * Display a listing of orders (V2 - Enhanced with filters & pagination)
     */
    public function index(Request $request)
    {
        $query = Order::query();

        // Filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('phone')) {
            $query->where('phone', 'like', '%' . $request->phone);
        }

        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $orders = $query->latest()
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'version' => 'v2',
            'data' => $orders->items(),
            'pagination' => [
                'total' => $orders->total(),
                'per_page' => $orders->perPage(),
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
            ],
        ]);
    }

    /**
     * Display the specified order (V2 - More details)
     */
    public function show(Order $order)
    {
        $cart = is_array($order->cart) ? $order->cart : json_decode($order->cart, true);

        return response()->json([
            'success' => true,
            'version' => 'v2',
            'data' => [
                'id' => $order->id,
                'phone' => $order->phone,
                'location' => $order->location,
                'notes' => $order->notes,
                'cart' => $cart,
                'subtotal' => $order->total - 10000,
                'delivery_fee' => 10000,
                'total' => $order->total,
                'status' => $order->status,
                'created_at' => $order->created_at->toIso8601String(),
                'updated_at' => $order->updated_at->toIso8601String(),
            ],
        ]);
    }

    /**
     * Store a newly created order (V2)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|max:25',
            'location' => 'required|string|max:255',
            'cart' => 'required|array|min:1',
            'cart.*.title' => 'required|string',
            'cart.*.price' => 'required|integer|min:0',
            'cart.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $order = Order::create([
            'phone' => $validated['phone'],
            'location' => $validated['location'],
            'cart' => $validated['cart'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
            'total' => $this->calculateTotal($validated['cart']),
        ]);

        return response()->json([
            'success' => true,
            'version' => 'v2',
            'message' => 'Order created successfully',
            'data' => $order,
        ], 201);
    }

    /**
     * Update the specified order (V2 - New feature)
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,on_the_way,delivered,cancelled',
            'notes' => 'nullable|string|max:500',
        ]);

        $order->update($validated);

        return response()->json([
            'success' => true,
            'version' => 'v2',
            'message' => 'Order updated successfully',
            'data' => $order,
        ]);
    }

    /**
     * Delete the specified order (V2 - New feature)
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return response()->json([
            'success' => true,
            'version' => 'v2',
            'message' => 'Order deleted successfully',
        ]);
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
