<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StockOpnameService;

class StockOpnameController extends Controller
{
    protected $stockOpnameService;

    public function __construct(StockOpnameService $stockOpnameService)
    {
        $this->stockOpnameService = $stockOpnameService;
    }

    // Menampilkan riwayat Stock Opname
    public function index()
    {
        $opnames = $this->stockOpnameService->getAllOpnames();
        $products = $this->stockOpnameService->getProducts();

        return view('stock-opnames.index', compact('opnames', 'products'));
    }

    // Menyimpan hasil pemeriksaan stok
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'actual_stock' => 'required|integer|min:0',
            'opname_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $this->stockOpnameService->createOpname(
            $validated,
            auth()->id(),
            $request->ip()
        );

        return redirect('/stock-opnames')
            ->with('success', 'Stock Opname berhasil disimpan!');
    }
}
