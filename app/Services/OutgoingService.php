<?php

namespace App\Services;

use App\Models\Outgoing;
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

    public function getAllOutgoings()
    {
        return $this->outgoingRepository->getAll();
    }

    public function getProducts()
    {
        return $this->outgoingRepository->getProducts();
    }

    public function createOutgoing(array $data, $userId, $ipAddress)
    {
        return DB::transaction(function () use ($data, $userId, $ipAddress) {
            $outgoing = $this->outgoingRepository->create(array_merge($data, [
                'confirmation_status' => 'pending',
            ]));

            $product = $this->outgoingRepository
                ->getProductById($data['product_id']);

            $this->auditLogService->createLog([
                'user_id' => $userId,
                'action' => 'Barang Keluar',
                'description' => 'Mencatat barang keluar sebanyak '
                    . $data['quantity']
                    . ' unit untuk produk '
                    . $product->name
                    . '. Penerima: '
                    . ($data['recipient'] ?? '-')
                    . '. Menunggu konfirmasi Staff.',
                'auditable_type' => Outgoing::class,
                'auditable_id' => $outgoing->id,
                'ip_address' => $ipAddress,
            ]);

            return $outgoing;
        });
    }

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
                    'Transaksi ini sudah dikonfirmasi sebelumnya.'
                );
            }

            $product = $this->outgoingRepository
                ->findProductForUpdate($lockedOutgoing->product_id);

            if ($product->stock < $lockedOutgoing->quantity) {
                throw new \RuntimeException(
                    'Stok tidak mencukupi untuk mengonfirmasi barang keluar.'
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
                'description' => 'Mengonfirmasi penyiapan barang keluar sebanyak '
                    . $lockedOutgoing->quantity
                    . ' unit untuk produk '
                    . $product->name
                    . '. Penerima: '
                    . ($lockedOutgoing->recipient ?? '-'),
                'auditable_type' => Outgoing::class,
                'auditable_id' => $lockedOutgoing->id,
                'ip_address' => $ipAddress,
            ]);

            return $lockedOutgoing;
        });
    }

    public function deleteOutgoing(Outgoing $outgoing, $userId, $ipAddress)
    {
        return DB::transaction(function () use ($outgoing, $userId, $ipAddress) {
            $lockedOutgoing = $this->outgoingRepository
                ->findForUpdate($outgoing->id);

            $product = $this->outgoingRepository
                ->findProductForUpdate($lockedOutgoing->product_id);

            if ($lockedOutgoing->confirmation_status === 'confirmed') {
                $product->increment('stock', $lockedOutgoing->quantity);
            }

            $this->auditLogService->createLog([
                'user_id' => $userId,
                'action' => 'Hapus Barang Keluar',
                'description' => 'Menghapus catatan barang keluar sebanyak '
                    . $lockedOutgoing->quantity
                    . ' unit untuk produk '
                    . $product->name
                    . '. Penerima: '
                    . ($lockedOutgoing->recipient ?? '-'),
                'auditable_type' => Outgoing::class,
                'auditable_id' => $lockedOutgoing->id,
                'ip_address' => $ipAddress,
            ]);

            $this->outgoingRepository->delete($lockedOutgoing);

            return true;
        });
    }
}
