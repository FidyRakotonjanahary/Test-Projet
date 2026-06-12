<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function __construct(protected ImageService $imageService)
    {
    }

    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return Product::query()
            ->with('category')
            ->when($filters['search'] ?? null, fn($q, $search) => $q->search($search))
            ->when($filters['category_id'] ?? null, fn($q, $catId) => $q->byCategory($catId))
            ->when($filters['status'] ?? null, fn($q, $status) => $q->active($status === 'active'))
            ->when(($filters['stock'] ?? null) === 'low', fn($q) => $q->lowStock())
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    public function store(array $data): Product
    {
        if (isset($data['image']) && $data['image']) {
            $data['image'] = $this->imageService->upload($data['image']);
        }

        return Product::create($data);
    }

    public function update(Product $product, array $data): Product
    {
        if (isset($data['image']) && $data['image']) {
            $data['image'] = $this->imageService->update($product->image, $data['image']);
        }

        $product->update($data);
        return $product;
    }

    public function delete(Product $product): void
    {
        // Image cleanup is handled by Product model boot method already, 
        // but we could also do it here if we want to bypass model hooks.
        $product->delete();
    }
}
