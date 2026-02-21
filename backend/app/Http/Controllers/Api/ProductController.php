<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->where('is_verified', true)->where('is_sold', false);

        if ($request->category) {
            $query->where('category', $request->category);
        }

        if ($request->condition) {
            $query->where('condition', $request->condition);
        }

        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->with('seller')->orderByDesc('created_at')->paginate(20);

        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::with('seller')->findOrFail($id);
        
        // Increment views
        $product->increment('views');

        return response()->json($product);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'condition' => 'nullable|in:new,like_new,good,fair,poor',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('products', 'public');
            }
        }

        $product = Product::create([
            'seller_id' => $request->user()->id,
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
            'price' => $request->price,
            'condition' => $request->condition ?? 'good',
            'images' => $imagePaths,
            'is_verified' => false,
        ]);

        return response()->json([
            'product' => $product,
            'message' => 'Product listed successfully. Pending verification.',
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::where('seller_id', $request->user()->id)->findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'category' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'condition' => 'sometimes|in:new,like_new,good,fair,poor',
        ]);

        $product->update($request->only([
            'name', 'description', 'category', 'price', 'condition'
        ]));

        // Reset verification if product is edited
        if ($product->is_verified) {
            $product->update(['is_verified' => false]);
        }

        return response()->json([
            'product' => $product,
            'message' => 'Product updated successfully',
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $product = Product::where('seller_id', $request->user()->id)->findOrFail($id);

        // Delete images
        if ($product->images) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }

    public function myListings(Request $request)
    {
        $products = $request->user()->products()->paginate(20);
        return response()->json($products);
    }

    public function verify(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_verified' => $request->is_verified]);

        return response()->json([
            'product' => $product,
            'message' => $request->is_verified ? 'Product verified successfully' : 'Product verification revoked',
        ]);
    }
}
