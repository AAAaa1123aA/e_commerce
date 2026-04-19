<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use Illuminate\Support\Str;

class ProductService
{
    protected $repository;

    public function __construct(ProductRepository $repository)
    {
        $this->repository = $repository;
    }

    public function listProducts()
    {
        return $this->repository->getAll();
    }

    public function storeProduct(array $data)
    {

        $data['slug'] = Str::slug($data['name']['en']);

        $images = $data['images'] ?? [];
        unset($data['images']);

        $product = $this->repository->create($data);

        if (!empty($images)) {
            foreach ($images as $index => $image) {
                $path = $image->store('products', 'public');

                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === 0
                ]);
            }
        }

        return $product->load('images');
    }

    public function getProduct($id)
    {
        return $this->repository->find($id);
    }

    public function updateProduct($id, array $data)
    {
        $product = $this->repository->find($id);
        \Log::info('Service: Repository update method is about to be called'); // أضف هذا السطر

        if (isset($data['name']['en'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name']['en']);
        }

        return $this->repository->update($product, $data);
    }

    public function deleteProduct($id)
    {
        $product = $this->repository->find($id);
        return $this->repository->delete($product);
    }
}
