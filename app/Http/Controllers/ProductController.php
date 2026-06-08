<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

       $products = Product::when($search, function ($query) use ($search) {
    $query->where('name', 'like', "%{$search}%")
          ->orWhere('sku', 'like', "%{$search}%");
})
->when($request->sort, function ($query) use ($request) {
    $query->orderBy($request->sort, 'asc');
})
->paginate(10);

        return response()->json($products);
    }
    public function dashboard()
{
    return response()->json([
        'total_products' => Product::count(),

        'active_products' => Product::where(
            'status',
            'active'
        )->count(),

        'inactive_products' => Product::where(
            'status',
            'inactive'
        )->count(),

        'total_stock_quantity' => Product::sum(
            'quantity'
        )
    ]);
}

    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());

        return response()->json([
            'message' => 'Product Created',
            'data' => $product
        ], 201);
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return response()->json([
            'message' => 'Product Updated',
            'data' => $product
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message' => 'Product Deleted'
        ]);
    }
}