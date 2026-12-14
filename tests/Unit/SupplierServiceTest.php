<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use App\Models\Supplier;
use App\Services\SupplierService;
use App\Services\AuditLogService;
use App\Repositories\SupplierRepository;

class SupplierServiceTest extends TestCase
{
    protected $supplierRepository;
    protected $auditLogService;
    protected $supplierService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->supplierRepository = Mockery::mock(SupplierRepository::class);
        $this->auditLogService = Mockery::mock(AuditLogService::class);

        $this->supplierService = new SupplierService(
            $this->supplierRepository,
            $this->auditLogService
        );
    }

    public function test_it_returns_all_suppliers_from_repository()
    {
        $suppliers = collect([
            new Supplier(['name' => 'Supplier A']),
            new Supplier(['name' => 'Supplier B']),
        ]);

        $this->supplierRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn($suppliers);

        $result = $this->supplierService->getAllSuppliers();

        $this->assertCount(2, $result);
    }

    public function test_it_returns_supplier_by_id()
    {
        $supplier = new Supplier(['name' => 'Supplier A']);

        $this->supplierRepository
            ->shouldReceive('findById')
            ->with(1)
            ->once()
            ->andReturn($supplier);

        $result = $this->supplierService->getSupplierById(1);

        $this->assertSame($supplier, $result);
    }

    public function test_it_creates_supplier_and_records_audit_log()
    {
        $data = ['name' => 'Supplier Baru'];
        $userId = 1;
        $ipAddress = '127.0.0.1';

        $supplier = new Supplier($data);
        $supplier->id = 10;

        $this->supplierRepository
            ->shouldReceive('create')
            ->with($data)
            ->once()
            ->andReturn($supplier);

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once()
            ->with([
                'user_id' => $userId,
                'action' => 'Tambah Supplier',
                'description' => 'Menambahkan supplier: Supplier Baru',
                'auditable_type' => Supplier::class,
                'auditable_id' => 10,
                'ip_address' => $ipAddress,
            ]);

        $result = $this->supplierService->createSupplier(
            $data,
            $userId,
            $ipAddress
        );

        $this->assertSame($supplier, $result);
    }

    public function test_it_updates_supplier_and_records_audit_log()
    {
        $supplier = new Supplier(['name' => 'Supplier Lama']);
        $supplier->id = 5;

        $data = ['name' => 'Supplier Baru'];
        $userId = 1;
        $ipAddress = '127.0.0.1';

        $this->supplierRepository
            ->shouldReceive('update')
            ->with($supplier, $data)
            ->once()
            ->andReturn($supplier);

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once()
            ->with([
                'user_id' => $userId,
                'action' => 'Update Supplier',
                'description' => 'Memperbarui supplier: Supplier Lama',
                'auditable_type' => Supplier::class,
                'auditable_id' => 5,
                'ip_address' => $ipAddress,
            ]);

        $result = $this->supplierService->updateSupplier(
            $supplier,
            $data,
            $userId,
            $ipAddress
        );

        $this->assertSame($supplier, $result);
    }

    public function test_it_deletes_supplier_and_records_audit_log()
    {
        $supplier = new Supplier(['name' => 'Supplier Uji']);
        $supplier->id = 7;

        $userId = 1;
        $ipAddress = '127.0.0.1';

        $this->supplierRepository
            ->shouldReceive('delete')
            ->with($supplier)
            ->once();

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once()
            ->with([
                'user_id' => $userId,
                'action' => 'Hapus Supplier',
                'description' => 'Menghapus supplier: Supplier Uji',
                'auditable_type' => Supplier::class,
                'auditable_id' => 7,
                'ip_address' => $ipAddress,
            ]);

        $result = $this->supplierService->deleteSupplier(
            $supplier,
            $userId,
            $ipAddress
        );

        $this->assertTrue($result);
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
