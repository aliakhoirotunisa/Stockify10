<?php

namespace App\Services;

use App\Models\Supplier;
use App\Repositories\SupplierRepository;

class SupplierService
{
    protected $supplierRepository;
    protected $auditLogService;

    public function __construct(
        SupplierRepository $supplierRepository,
        AuditLogService $auditLogService
    ) {
        $this->supplierRepository = $supplierRepository;
        $this->auditLogService = $auditLogService;
    }

    public function getAllSuppliers()
    {
        return $this->supplierRepository->getAll();
    }

    public function getSupplierById($id)
    {
        return $this->supplierRepository->findById($id);
    }

    public function createSupplier(array $data, $userId, $ipAddress)
    {
        $data['is_active'] = true;

        $supplier = $this->supplierRepository->create($data);

        $this->auditLogService->createLog([
            'user_id' => $userId,
            'action' => 'Tambah Supplier',
            'description' => 'Menambahkan supplier: ' . $supplier->name,
            'auditable_type' => Supplier::class,
            'auditable_id' => $supplier->id,
            'ip_address' => $ipAddress,
        ]);

        return $supplier;
    }

    public function updateSupplier(
        Supplier $supplier,
        array $data,
        $userId,
        $ipAddress
    ) {
        $this->supplierRepository->update($supplier, $data);

        $this->auditLogService->createLog([
            'user_id' => $userId,
            'action' => 'Update Supplier',
            'description' => 'Memperbarui supplier: ' . $supplier->name,
            'auditable_type' => Supplier::class,
            'auditable_id' => $supplier->id,
            'ip_address' => $ipAddress,
        ]);

        return $supplier;
    }

    public function deactivateSupplier(
        Supplier $supplier,
        $userId,
        $ipAddress
    ) {
        if (!$supplier->is_active) {
            return false;
        }

        $supplierName = $supplier->name;

        $this->supplierRepository->update($supplier, [
            'is_active' => false,
        ]);

        $this->auditLogService->createLog([
            'user_id' => $userId,
            'action' => 'Nonaktifkan Supplier',
            'description' => 'Menonaktifkan supplier: ' . $supplierName,
            'auditable_type' => Supplier::class,
            'auditable_id' => $supplier->id,
            'ip_address' => $ipAddress,
        ]);

        return true;
    }

    public function activateSupplier(
        Supplier $supplier,
        $userId,
        $ipAddress
    ) {
        if ($supplier->is_active) {
            return false;
        }

        $supplierName = $supplier->name;

        $this->supplierRepository->update($supplier, [
            'is_active' => true,
        ]);

        $this->auditLogService->createLog([
            'user_id' => $userId,
            'action' => 'Aktifkan Supplier',
            'description' => 'Mengaktifkan kembali supplier: ' . $supplierName,
            'auditable_type' => Supplier::class,
            'auditable_id' => $supplier->id,
            'ip_address' => $ipAddress,
        ]);

        return true;
    }
}
