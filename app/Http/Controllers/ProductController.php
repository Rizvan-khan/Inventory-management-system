<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //product controller

    use ApiResponseTrait;

    public function Store(ProductRequest $request)
    {
        $productData  = $request->validated();
        try {
            $product = \App\Models\Product::create($productData);
            return $this->successResponse($product, 'Product created successfully', 200);
            // return response()->json(['message' => 'Product created successfully', 'product' => $product], 201);

        } catch (\Exception $e) {
            return $this->errorResponse('Product not added', 500, ['error' => $e->getMessage()]);
            // return response()->json(['message' => 'Failed to create product', 'error' => $e->getMessage()], 500);
        }
    }

    public function Index()
    {
        $products = \App\Models\Product::all();
        return $this->successResponse($products, 'Products retrieved successfully', 200);
    }

    public function Show($id)
    {
        $product = \App\Models\Product::find($id);
        if (!$product) {
            return $this->errorResponse('Product not found', 404);
            // return response()->json(['message' => 'Product not found'], 404);
        }
        return $this->successResponse($product, 'Product retrieved successfully', 200);
    }

    public function Update(ProductRequest $request, $id)
    {
        $productData  = $request->validated();
        $product = \App\Models\Product::find($id);
        if (!$product) {
            return $this->errorResponse('Product not found', 404);
            // return response()->json(['message' => 'Product not found'], 404);
        }
        try {
            $product->update($productData);
            return $this->successResponse($product, 'Product updated successfully', 200);
            // return response()->json(['message' => 'Product updated successfully', 'product' => $product], 200);

        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update product', 500, ['error' => $e->getMessage()]);
            // return response()->json(['message' => 'Failed to update product', 'error' => $e->getMessage()], 500);
        }
    }

    public function Destroy($id)
    {
        $product = \App\Models\Product::find($id);
        if (!$product) {
            return $this->errorResponse('Product not found', 404);
            // return response()->json(['message' => 'Product not found'], 404);
        }
        try {
            $product->delete();
            return $this->successResponse(null, 'Product deleted successfully', 200);
            // return response()->json(['message' => 'Product deleted successfully'], 200);

        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete product', 500, ['error' => $e->getMessage()]);
            // return response()->json(['message' => 'Failed to delete product', 'error' => $e->getMessage()], 500);
        }
    }



    public function Search(Request $request)
    {

        // search with name,sku code ,sort by price ,filter by category id 
        $query = \App\Models\Product::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('sku')) {
            $query->where('sku', 'like', '%' . $request->input('sku') . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('sort_by_price')) {
            $sortDirection = $request->input('sort_by_price') === 'asc' ? 'asc' : 'desc';
            $query->orderBy('price', $sortDirection);
        }

        $products = $query->paginate(10);

        return $this->successResponse($products, 'Products retrieved successfully', 200);
    }


}
