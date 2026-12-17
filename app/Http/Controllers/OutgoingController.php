<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Outgoing;
use App\Services\OutgoingService;

class OutgoingController extends Controller
{
    protected $outgoingService;

    public function __construct(OutgoingService $outgoingService)
    {
        $this->outgoingService = $outgoingService;
    }

    // Menampilkan data barang keluar
    public function index()
    {
        $outgoings = $this->outgoingService->getAllOutgoings();
        $products = $this->outgoingService->getProducts();

        return view('outgoings.index', compact('outgoings', 'products'));
    }

    // Mencatat barang keluar tanpa langsung mengurangi stok
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                Rule::exists('products', 'id')
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'quantity' => 'required|integer|min:1',
            'outgoing_date' => 'required|date',
            'recipient' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ], [
            'product_id.exists' => 'Produk tidak tersedia atau sudah dinonaktifkan.',
        ]);

        $this->outgoingService->createOutgoing(
            $validated,
            auth()->id(),
            $request->ip()
        );

        return redirect('/outgoings')
            ->with(
                'success',
                'Barang keluar berhasil dicatat dan menunggu konfirmasi Staff.'
            );
    }

    // Konfirmasi penyiapan barang oleh Staff
    public function confirm(Outgoing $outgoing)
    {
        try {
            $this->outgoingService->confirmOutgoing(
                $outgoing,
                auth()->id(),
                request()->ip()
            );
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'confirmation' => $e->getMessage(),
            ]);
        }

        return redirect('/outgoings')
            ->with(
                'success',
                'Penyiapan barang berhasil dikonfirmasi. Stok telah diperbarui.'
            );
    }

    // Menghapus transaksi barang keluar
    public function destroy(Outgoing $outgoing)
    {
        $this->outgoingService->deleteOutgoing(
            $outgoing,
            auth()->id(),
            request()->ip()
        );

        return redirect('/outgoings')
            ->with('success', 'Catatan barang keluar berhasil dihapus!');
    }
}
