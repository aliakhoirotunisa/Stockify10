<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incoming;
use App\Services\IncomingService;
use Illuminate\Validation\Rule;

class IncomingController extends Controller
{
    protected $incomingService;

    public function __construct(IncomingService $incomingService)
    {
        $this->incomingService = $incomingService;
    }

    // Menampilkan data barang masuk
    public function index()
    {
        $incomings = $this->incomingService->getAllIncomings();
        $products = $this->incomingService->getProducts();
        $suppliers = $this->incomingService->getSuppliers();

        return view('incomings.index', compact(
            'incomings',
            'products',
            'suppliers'
        ));
    }

    // Mencatat barang masuk tanpa langsung menambah stok
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                Rule::exists('products', 'id')
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'supplier_id' => [
                'required',
                Rule::exists('suppliers', 'id')
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'quantity' => 'required|integer|min:1',
            'incoming_date' => 'required|date',
            'description' => 'nullable|string',
        ], [
            'product_id.exists' => 'Produk tidak tersedia atau sudah dinonaktifkan.',
            'supplier_id.exists' => 'Supplier tidak tersedia atau sudah dinonaktifkan.',
        ]);

        $this->incomingService->createIncoming(
            $validated,
            auth()->id(),
            $request->ip()
        );

        return redirect('/incomings')
            ->with(
                'success',
                'Barang masuk berhasil dicatat dan menunggu konfirmasi Staff.'
            );
    }

    // Konfirmasi penerimaan barang oleh Staff
    public function confirm(Incoming $incoming)
    {
        try {
            $this->incomingService->confirmIncoming(
                $incoming,
                auth()->id(),
                request()->ip()
            );
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'confirmation' => $e->getMessage(),
            ]);
        }

        return redirect('/incomings')
            ->with(
                'success',
                'Penerimaan barang berhasil dikonfirmasi. Stok telah diperbarui.'
            );
    }

    // Menghapus catatan barang masuk
    public function destroy(Incoming $incoming)
    {
        try {
            $this->incomingService->deleteIncoming(
                $incoming,
                auth()->id(),
                request()->ip()
            );
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'incoming' => $e->getMessage(),
            ]);
        }

        return redirect('/incomings')
            ->with('success', 'Catatan barang masuk berhasil dihapus!');
    }
}
