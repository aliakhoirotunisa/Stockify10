<?php

namespace App\Services;

use App\Models\Outgoing;
use App\Models\Product;
use App\Repositories\OutgoingRepository;
use Illuminate\Support\Facades\DB;

class OutgoingService
{
    protected $outgoingRepository;
    protected $auditLogService;

    public function __construct(
        OutgoingRepository $outgoingRepository,
        AuditLogService $auditLogService
    ) {
        $this->outgoingRepository = $outgoingRepository;
        $this->auditLogService = $auditLogService;
    }

    // Menampilkan seluruh data barang keluar.
    public function getAllOutgoings()
    {
        return $this->outgoingRepository->getAll();
    }

    // Mengambil daftar produk aktif.
    public function getProducts()
    {
        return $this->outgoingRepository->getProducts();
    }

    // Membuat transaksi barang keluar dengan status pending.
    public function createOutgoing(array $data, $userId, $ipAddress)
    {
        return DB::transaction(function () use ($data, $userId, $ipAddress) {

            $product = Product::whereKey($data['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$product->is_active) {
                throw new \RuntimeException(
                    'Produk sudah dinonaktifkan dan tidak dapat digunakan untuk transaksi barang keluar.'
                );
            }

            $outgoing = $this->outgoingRepository->create(
                array_merge($data, [
                    'confirmation_status' => 'pending',
                ])
            );

            $this->auditLogService->createLog([
                'user_id' => $userId,
                'action' => 'Barang Keluar',
                'description' => 'Mencatat barang keluar sebanyak '
                    . $data['quantity']
                    . ' unit untuk produk '
                    . $product->name
                    . '. Menunggu konfirmasi Staff.',
                'auditable_type' => Outgoing::class,
                'auditable_id' => $outgoing->id,
                'ip_address' => $ipAddress,
            ]);

            return $outgoing;
        });
    }

    // Mengonfirmasi barang keluar dan memperbarui stok.
    public function confirmOutgoing(Outgoing $outgoing, $userId, $ipAddress)
    {
        if ($outgoing->confirmation_status !== 'pending') {
            throw new \RuntimeException(
                'Transaksi ini sudah dikonfirmasi sebelumnya.'
            );
        }

        return DB::transaction(function () use ($outgoing, $userId, $ipAddress) {

            $lockedOutgoing = $this->outgoingRepository
                ->findForUpdate($outgoing->id);

            if ($lockedOutgoing->confirmation_status !== 'pending') {
                throw new \RuntimeException(
                    'Transaksi sudah dikonfirmasi.'
                );
            }

            $product = $this->outgoingRepository
                ->findProductForUpdate($lockedOutgoing->product_id);

            if ($product->stock < $lockedOutgoing->quantity) {
                throw new \RuntimeException(
                    'Stok produk tidak mencukupi untuk transaksi barang keluar.'
                );
            }

            $product->decrement('stock', $lockedOutgoing->quantity);

            $lockedOutgoing->update([
                'confirmation_status' => 'confirmed',
                'confirmed_by' => $userId,
                'confirmed_at' => now(),
            ]);

            $this->auditLogService->createLog([
                'user_id' => $userId,
                'action' => 'Konfirmasi Barang Keluar',
                'description' => 'Mengonfirmasi pengeluaran '
                    . $lockedOutgoing->quantity
                    . ' unit untuk produk '
                    . $product->name,
                'auditable_type' => Outgoing::class,
                'auditable_id' => $lockedOutgoing->id,
                'ip_address' => $ipAddress,
            ]);

            return $lockedOutgoing;
        });
    }

    // Menghapus catatan barang keluar.
    public function deleteOutgoing(Outgoing $outgoing, $userId, $ipAddress)
    {
        return DB::transaction(function () use ($outgoing, $userId, $ipAddress) {

            $lockedOutgoing = $this->outgoingRepository
                ->findForUpdate($outgoing->id);

            $product = $this->outgoingRepository
                ->findProductForUpdate($lockedOutgoing->product_id);

            $quantity = $lockedOutgoing->quantity;
            $productName = $product->name;
            $outgoingId = $lockedOutgoing->id;

            // Stok dikembalikan jika transaksi sudah dikonfirmasi.
            if ($lockedOutgoing->confirmation_status === 'confirmed') {
                $product->increment('stock', $quantity);
            }

            $this->outgoingRepository->delete($lockedOutgoing);

            $this->auditLogService->createLog([
                'user_id' => $userId,
                'action' => 'Hapus Barang Keluar',
                'description' => 'Menghapus catatan barang keluar sebanyak '
                    . $quantity
                    . ' unit untuk produk '
                    . $productName,
                'auditable_type' => Outgoing::class,
                'auditable_id' => $outgoingId,
                'ip_address' => $ipAddress,
            ]);

            return true;
        });
    }
}
