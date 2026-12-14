<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Incoming;
use App\Models\Outgoing;
use App\Models\StockOpname;

class ReportRepository
{
    public function getTotalProducts()
    {
        return Product::count();
    }

    public function getTotalStock()
    {
        return Product::sum('stock');
    }

    public function getTotalIncoming()
    {
        return Incoming::where('confirmation_status', 'confirmed')
            ->sum('quantity');
    }

    public function getTotalOutgoing()
    {
        return Outgoing::where('confirmation_status', 'confirmed')
            ->sum('quantity');
    }

    public function getTotalOpname()
    {
        return StockOpname::count();
    }

    public function getProducts()
    {
        return Product::latest()->get();
    }

    public function getIncomings()
    {
        return Incoming::with(['product', 'supplier'])
            ->where('confirmation_status', 'confirmed')
            ->latest()
            ->get();
    }

    public function getOutgoings()
    {
        return Outgoing::with('product')
            ->where('confirmation_status', 'confirmed')
            ->latest()
            ->get();
    }

    public function getOpnames()
    {
        return StockOpname::with('product')
            ->latest()
            ->get();
    }
}
