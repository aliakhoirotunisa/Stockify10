<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Services\SupplierService;

class SupplierController extends Controller
{
    protected $supplierService;

    public function __construct(SupplierService $supplierService)
    {
        $this->supplierService = $supplierService;
    }

    public function index()
    {
        $suppliers = $this->supplierService->getAllSuppliers();

        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        $this->supplierService->createSupplier(
            $validated,
            auth()->id(),
            $request->ip()
        );

        return redirect('/suppliers')->with(
            'success',
            'Supplier berhasil ditambahkan!'
        );
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        $this->supplierService->updateSupplier(
            $supplier,
            $validated,
            auth()->id(),
            $request->ip()
        );

        return redirect('/suppliers')->with(
            'success',
            'Supplier berhasil diperbarui!'
        );
    }

    public function deactivate(Request $request, Supplier $supplier)
    {
        $this->supplierService->deactivateSupplier(
            $supplier,
            auth()->id(),
            $request->ip()
        );

        return redirect('/suppliers')->with(
            'success',
            'Supplier berhasil dinonaktifkan. Riwayat transaksi tetap tersimpan!'
        );
    }

    public function activate(Request $request, Supplier $supplier)
    {
        $this->supplierService->activateSupplier(
            $supplier,
            auth()->id(),
            $request->ip()
        );

        return redirect('/suppliers')->with(
            'success',
            'Supplier berhasil diaktifkan kembali!'
        );
    }
}
