<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function getMovements(array $filters = []): LengthAwarePaginator
    {
        return StockMovement::query()
            ->with(['product', 'user'])
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->whereHas('product', fn($pq) => $pq->search($search));
            })
            ->when($filters['type'] ?? null, fn($q, $type) => $q->where('type', $type))
            ->latest()
            ->paginate(20)
            ->withQueryString();
    }

    public function getLowStockProducts()
    {
        return Product::lowStock()->with('category')->get();
    }

    public function addMovement(Product $product, array $data): StockMovement
    {
        return DB::transaction(function () use ($product, $data) {
            // Update product quantity
            if ($data['type'] === 'in') {
                $product->increment('quantity', $data['quantity']);
            } elseif ($data['type'] === 'out') {
                $product->decrement('quantity', $data['quantity']);
            } elseif ($data['type'] === 'adjustment') {
                $product->update(['quantity' => $data['quantity']]);
            }

            return StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'reason' => $data['reason'] ?? null,
                'unit_price' => $data['unit_price'] ?? $product->price,
            ]);
        });
    }
}
