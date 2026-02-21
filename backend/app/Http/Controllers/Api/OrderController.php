<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with(['product', 'seller'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);

        if (!$product->is_verified) {
            return response()->json(['message' => 'Product is not verified'], 400);
        }

        if ($product->is_sold) {
            return response()->json(['message' => 'Product is already sold'], 400);
        }

        $totalAmount = $product->price * $request->quantity;

        $order = Order::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'seller_id' => $product->seller_id,
            'quantity' => $request->quantity,
            'total_amount' => $totalAmount,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return response()->json([
            'order' => $order->load(['product', 'seller']),
            'message' => 'Order placed successfully',
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->orWhere('seller_id', $request->user()->id)
            ->with(['product', 'seller', 'user'])
            ->findOrFail($id);

        return response()->json($order);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,completed,cancelled',
        ]);

        $order = Order::where(function ($query) use ($request) {
            $query->where('user_id', $request->user()->id)
                ->orWhere('seller_id', $request->user()->id);
        })->findOrFail($id);

        // Validate status transitions
        $validTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['shipped', 'cancelled'],
            'shipped' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        if (!in_array($request->status, $validTransitions[$order->status])) {
            return response()->json([
                'message' => 'Invalid status transition from ' . $order->status,
            ], 400);
        }

        $order->update(['status' => $request->status]);

        // If order is completed, mark product as sold
        if ($request->status === 'completed') {
            $order->product->update(['is_sold' => true]);
        }

        return response()->json([
            'order' => $order->fresh(['product', 'seller', 'user']),
            'message' => 'Order status updated successfully',
        ]);
    }
}
