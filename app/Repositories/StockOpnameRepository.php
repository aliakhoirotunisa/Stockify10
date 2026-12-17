<?php

namespace App\Repositories;

use App\Models\StockOpname;
use App\Models\Product;

class StockOpnameRepository
{
    public function getAll()
    {
        return StockOpname::with('product')
            ->latest()
            ->get();
    }

    public function getProducts()
    {
        return Product::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function findProductForUpdate($id)
    {
        return Product::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function create(array $data)
    {
        return StockOpname::create($data);
    }
}
