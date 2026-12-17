<?php

namespace App\Repositories;

use App\Models\Incoming;
use App\Models\Product;
use App\Models\Supplier;

class IncomingRepository
{
    public function getAll()
    {
        return Incoming::with(['product', 'supplier', 'confirmer'])
            ->latest()
            ->get();
    }

    public function getProducts()
    {
        return Product::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function getSuppliers()
    {
        return Supplier::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function create(array $data)
    {
        return Incoming::create($data);
    }

    public function findForUpdate($id)
    {
        return Incoming::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function findProductForUpdate($id)
    {
        return Product::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function delete(Incoming $incoming)
    {
        return $incoming->delete();
    }
}
