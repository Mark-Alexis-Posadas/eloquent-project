<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * READ ALL (List + Search + Filtering + Pagination)
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Optional: kung gusto mo active lang lumalabas by default
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Filter by Search Title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by Max Price
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        return response()->json($query->paginate(10));
    }

    /**
     * CREATE (Store new product)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'is_active'      => 'boolean',
        ]);

        // Default values kung walang naipasa
        $validated['stock_quantity'] = $request->input('stock_quantity', 0);
        $validated['is_active']      = $request->input('is_active', true);

        // Note: Ang 'slug' ay automatic nang ike-create sa Product Model static boot method
        $product = Product::create($validated);

        return response()->json([
            'message' => 'Product created successfully',
            'data'    => $product->load('category'),
        ], 201);
    }

    /**
     * READ SINGLE (Show single product detail)
     */
    public function show(Product $product)
    {
        return response()->json($product->load('category'));
    }

    /**
     * UPDATE (Update existing product)
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id'    => 'sometimes|required|exists:categories,id',
            'title'          => 'sometimes|required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'sometimes|required|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'is_active'      => 'sometimes|boolean',
        ]);

        $product->update($validated);

        return response()->json([
            'message' => 'Product updated successfully',
            'data'    => $product->load('category'),
        ]);
    }

    /**
     * DELETE (Remove product)
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully',
        ]);
    }
}
