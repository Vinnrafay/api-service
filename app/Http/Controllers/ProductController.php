<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::paginate(5);
        return ProductResource::collection($products);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request ->validate([
            'sku' => 'required|string|unique:products,sku',
            'name' => 'required|string',
            'brand' => 'required|string',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'category' => 'required|string',
        ]);

        $product = Product::create($request->all());
        return response()->json([
            'message' => 'Data produk berhasil dibuat',
            'data' => new ProductResource($product)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
public function show(string $id)
{
    $product = Product::find($id);
    if (!$product) {
        return response()->json([
            'message' => 'Data tidak ada'
        ], 404);
    }
    return new ProductResource($product);
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request ->validate([
            'sku' => 'sometimes|required|string|unique:products,sku,' . $product->id,
            'name' => 'sometimes|required|string',
            'brand' => 'sometimes|required|string',
            'price' => 'sometimes|required|integer',
            'stock' => 'sometimes|required|integer',
            'category' => 'sometimes|required|string',
        ]);

        $product->update($request->all());
        return response()->json([
            'message' => 'Data produk berhasil diupdate',
            'data' => $product
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json([
            'message' => 'Data produk berhasil dihapus'
        ], 200);
    }
}
