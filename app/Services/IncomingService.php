<?php

namespace App\Services;

use App\Models\Incoming;
use App\Models\Product;
use App\Repositories\IncomingRepository;
use Illuminate\Support\Facades\DB;

class IncomingService
{
    protected $incomingRepository;
    protected $auditLogService;

    public function __construct(
        IncomingRepository $incomingRepository,
        AuditLogService $auditLogService
    ) {
        $this->incomingRepository = $incomingRepository;
        $this->auditLogService = $auditLogService;
    }

    // Menampilkan seluruh data barang masuk.
    public function getAllIncomings()
    {
        return $this->incomingRepository->getAll();
    }

    // Mengambil daftar produk.
    public function getProducts()
    {
        return $this->incomingRepository->getProducts();
    }

    // Mengambil daftar supplier.
    public function getSuppliers()
    {
        return $this->incomingRepository->getSuppliers();
    }

    // Membuat transaksi barang masuk dengan status pending.
    public function createIncoming(array $data, $userId, $ipAddress)
    {
        return DB::transaction(function () use ($data, $userId, $ipAddress) {

            $incoming = $this->incomingRepository->create(
                array_merge($data, [
                    'confirmation_status' => 'pending',
                ])
            );

            $product = Product::findOrFail($data['product_id']);

            $this->auditLogService->createLog([
                'user_id' => $userId,
                'action' => 'Barang Masuk',
                'description' => 'Mencatat barang masuk sebanyak '
                    . $data['quantity']
                    . ' unit untuk produk '
                    . $product->name
                    . '. Menunggu konfirmasi Staff.',
                'auditable_type' => Incoming::class,
                'auditable_id' => $incoming->id,
                'ip_address' => $ipAddress,
            ]);

            return $incoming;
        });
    }

    // Mengonfirmasi barang masuk dan memperbarui stok.
    public function confirmIncoming(Incoming $incoming, $userId, $ipAddress)
    {
        if ($incoming->confirmation_status !== 'pending') {
            throw new \RuntimeException(
                'Transaksi ini sudah dikonfirmasi sebelumnya.'
            );
        }

        return DB::transaction(function () use ($incoming, $userId, $ipAddress) {

            $lockedIncoming = $this->incomingRepository
                ->findForUpdate($incoming->id);

            if ($lockedIncoming->confirmation_status !== 'pending') {
                throw new \RuntimeException(
                    'Transaksi sudah dikonfirmasi.'
                );
            }

            $product = $this->incomingRepository
                ->findProductForUpdate($lockedIncoming->product_id);

            $product->increment('stock', $lockedIncoming->quantity);

            $lockedIncoming->update([
                'confirmation_status' => 'confirmed',
                'confirmed_by' => $userId,
                'confirmed_at' => now(),
            ]);

            $this->auditLogService->createLog([
                'user_id' => $userId,
                'action' => 'Konfirmasi Barang Masuk',
                'description' => 'Mengonfirmasi penerimaan '
                    . $lockedIncoming->quantity
                    . ' unit untuk produk '
                    . $product->name,
                'auditable_type' => Incoming::class,
                'auditable_id' => $lockedIncoming->id,
                'ip_address' => $ipAddress,
            ]);

            return $lockedIncoming;
        });
    }

    // Menghapus catatan barang masuk.
    public function deleteIncoming(Incoming $incoming, $userId, $ipAddress)
    {
        return DB::transaction(function () use ($incoming, $userId, $ipAddress) {

            $lockedIncoming = $this->incomingRepository
                ->findForUpdate($incoming->id);

            $product = $this->incomingRepository
                ->findProductForUpdate($lockedIncoming->product_id);

            $quantity = $lockedIncoming->quantity;
            $productName = $product->name;
            $incomingId = $lockedIncoming->id;

            // Stok disesuaikan jika transaksi sudah dikonfirmasi.
            if ($lockedIncoming->confirmation_status === 'confirmed') {

                if ($product->stock < $quantity) {
                    throw new \RuntimeException(
                        'Catatan tidak dapat dihapus karena stok saat ini '
                        . 'tidak mencukupi untuk penyesuaian.'
                    );
                }

                $product->decrement('stock', $quantity);
            }

            $this->incomingRepository->delete($lockedIncoming);

            $this->auditLogService->createLog([
                'user_id' => $userId,
                'action' => 'Hapus Barang Masuk',
                'description' => 'Menghapus catatan barang masuk sebanyak '
                    . $quantity
                    . ' unit untuk produk '
                    . $productName,
                'auditable_type' => Incoming::class,
                'auditable_id' => $incomingId,
                'ip_address' => $ipAddress,
            ]);

            return true;
        });
    }
}
