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
        \Log::info('--- Start Update Debugging ---');
        \Log::info('Data received in Repository:', $data); // 1. لنرى ما الذي وصل فعلاً

        $product->fill($data);


        \Log::info('Dirty data (what Laravel thinks changed):', $product->getDirty());

        $result = $product->save();

        \Log::info('Save result:', ['success' => $result]);
        \Log::info('Was changed:', ['changed' => $product->wasChanged()]);
        \Log::info('--- End Update Debugging ---');

        return $product->refresh();
    }

    public function delete(Product $product)
    {
        return $product->delete();
    }
}
