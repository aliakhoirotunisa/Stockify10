<?php

namespace App\Services;

use App\Models\StockOpname;
use App\Repositories\StockOpnameRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockOpnameService
{
    protected $stockOpnameRepository;
    protected $auditLogService;

    public function __construct(
        StockOpnameRepository $stockOpnameRepository,
        AuditLogService $auditLogService
    ) {
        $this->stockOpnameRepository = $stockOpnameRepository;
        $this->auditLogService = $auditLogService;
    }

    public function getAllOpnames()
    {
        return $this->stockOpnameRepository->getAll();
    }

    public function getProducts()
    {
        return $this->stockOpnameRepository->getProducts();
    }

    public function createOpname(array $data, $userId, $ipAddress)
    {
        return DB::transaction(function () use ($data, $userId, $ipAddress) {
            $product = $this->stockOpnameRepository
                ->findProductForUpdate($data['product_id']);

            if (!$product->is_active) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk sudah dinonaktifkan dan tidak dapat digunakan untuk Stock Opname.',
                ]);
            }

            $systemStock = $product->stock;
            $actualStock = $data['actual_stock'];
            $difference = $actualStock - $systemStock;

            $opname = $this->stockOpnameRepository->create([
                'product_id' => $product->id,
                'system_stock' => $systemStock,
                'actual_stock' => $actualStock,
                'difference' => $difference,
                'opname_date' => $data['opname_date'],
                'description' => $data['description'] ?? null,
            ]);

            $product->update([
                'stock' => $actualStock,
            ]);

            $this->auditLogService->createLog([
                'user_id' => $userId,
                'action' => 'Stock Opname',
                'description' => 'Melakukan pemeriksaan stok produk '
                    . $product->name
                    . '. Stok sistem: '
                    . $systemStock
                    . ', stok aktual: '
                    . $actualStock
                    . ', selisih: '
                    . $difference,
                'auditable_type' => StockOpname::class,
                'auditable_id' => $opname->id,
                'ip_address' => $ipAddress,
            ]);

            return $opname;
        });
    }
}
