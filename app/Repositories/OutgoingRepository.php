<?php

namespace App\Repositories;

use App\Models\Outgoing;
use App\Models\Product;

class OutgoingRepository
{
    public function getAll()
    {
        return Outgoing::with(['product', 'confirmer'])
            ->latest()
            ->get();
    }

    public function getProducts()
    {
        return Product::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function getProductById($id)
    {
        return Product::findOrFail($id);
    }

    public function create(array $data)
    {
        return Outgoing::create($data);
    }

    public function findForUpdate($id)
    {
        return Outgoing::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function findProductForUpdate($id)
    {
        return Product::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function delete(Outgoing $outgoing)
    {
        return $outgoing->delete();
    }
}
