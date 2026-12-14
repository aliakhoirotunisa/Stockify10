<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incoming;
use App\Models\AuditLog;
use App\Services\IncomingService;
use Illuminate\Validation\ValidationException;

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
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'incoming_date' => 'required|date',
            'description' => 'nullable|string',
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
