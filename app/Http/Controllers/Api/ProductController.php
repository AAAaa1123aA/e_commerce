<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $products = $this->productService->listProducts();
        return response()->json([
            'success' => true,
            'data' => $products
        ], 200);
    }

    public function store(StoreProductRequest $request)
    {

        $product = $this->productService->storeProduct($request->validated());

        return response()->json([
            'message' => __('messages.Product created successfully!'),
            'data' => $product
        ], 201);
    }

    public function show($id)
    {
        $product = $this->productService->getProduct($id);
        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    public function update(UpdateProductRequest $request, $id)
    {
        \Log::info('Raw Request Data:', $request->all());
        \Log::info('Validated Data:', $request->validated());
        $product = $this->productService->updateProduct($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => __('messages.Product updated successfully'),
            'data' => $product
        ]);
    }

    public function destroy($id)
    {
        $this->productService->deleteProduct($id);

        return response()->json([
            'success' => true,
            'message' => __('messages.Product deleted successfully')
        ], 200);
    }
}
