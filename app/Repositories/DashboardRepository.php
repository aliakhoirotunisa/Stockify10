<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Incoming;
use App\Models\Outgoing;

class DashboardRepository
{
    public function getTotalProducts()
    {
        return Product::count();
    }

    public function getTotalStock()
    {
        return Product::sum('stock');
    }

    public function getLowStockCount()
    {
        return Product::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();
    }

    public function getTotalSuppliers()
    {
        return Supplier::count();
    }

    public function getMonthlyIncoming($year)
    {
        return Incoming::selectRaw(
            'MONTH(incoming_date) as month, SUM(quantity) as total'
        )
            ->where('confirmation_status', 'confirmed')
            ->whereYear('incoming_date', $year)
            ->groupByRaw('MONTH(incoming_date)')
            ->get();
    }

    public function getMonthlyOutgoing($year)
    {
        return Outgoing::selectRaw(
            'MONTH(outgoing_date) as month, SUM(quantity) as total'
        )
            ->where('confirmation_status', 'confirmed')
            ->whereYear('outgoing_date', $year)
            ->groupByRaw('MONTH(outgoing_date)')
            ->get();
    }
}
