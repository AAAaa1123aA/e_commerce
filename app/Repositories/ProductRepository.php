<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository
{
    public function create(array $data)
    {
        return Product::create($data);
    }

    public function getAll()
    {

        return Product::with('category')->latest()->get();
    }

    public function getAllActive()
    {
        return Product::where('is_active', true)->with('category')->get();
    }

    public function find($id)
    {
        return Product::with(['category', 'images'])->findOrFail($id);
    }

    public function update(Product $product, array $data)
    {
        \Log::info('Repository: Update method reached!'); // أضف هذا السطر
        $product->fill($data);
        $product->save();
        return $product;
    }

    public function delete(Product $product)
    {
        return $product->delete();
    }
}
