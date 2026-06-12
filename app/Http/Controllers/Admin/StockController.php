<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StockMovementRequest;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StockController extends Controller
{
    public function __construct(protected StockService $stockService)
    {
    }

    public function index(Request $request)
    {
        return Inertia::render('Admin/Stock/Index', [
            'movements' => $this->stockService->getMovements($request->all()),
            'lowStockProducts' => $this->stockService->getLowStockProducts(),
            'filters' => $request->only(['search', 'type']),
        ]);
    }

    public function addMovement(StockMovementRequest $request, Product $product)
    {
        if ($request->type === 'out' && $product->quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Stock insuffisant pour cette opération.']);
        }

        $this->stockService->addMovement($product, $request->validated());

        return redirect()->back()->with('success', 'Mouvement de stock enregistré.');
    }
}
