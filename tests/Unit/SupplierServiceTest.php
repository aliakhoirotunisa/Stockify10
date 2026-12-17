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
        $expectedData = [
            'name' => 'Supplier Baru',
            'is_active' => true,
        ];

        $userId = 1;
        $ipAddress = '127.0.0.1';

        $supplier = new Supplier($expectedData);
        $supplier->id = 10;

        $this->supplierRepository
            ->shouldReceive('create')
            ->with($expectedData)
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
        $this->assertTrue($result->is_active);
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
            ->once();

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

    public function test_it_deactivates_supplier_and_records_audit_log()
    {
        $supplier = new Supplier([
            'name' => 'Supplier Uji',
            'is_active' => true,
        ]);
        $supplier->id = 7;

        $userId = 1;
        $ipAddress = '127.0.0.1';

        $this->supplierRepository
            ->shouldReceive('update')
            ->with($supplier, ['is_active' => false])
            ->once();

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once()
            ->with([
                'user_id' => $userId,
                'action' => 'Nonaktifkan Supplier',
                'description' => 'Menonaktifkan supplier: Supplier Uji',
                'auditable_type' => Supplier::class,
                'auditable_id' => 7,
                'ip_address' => $ipAddress,
            ]);

        $result = $this->supplierService->deactivateSupplier(
            $supplier,
            $userId,
            $ipAddress
        );

        $this->assertTrue($result);
    }

    public function test_it_does_not_deactivate_an_already_inactive_supplier()
    {
        $supplier = new Supplier([
            'name' => 'Supplier Uji',
            'is_active' => false,
        ]);
        $supplier->id = 7;

        $this->supplierRepository
            ->shouldNotReceive('update');

        $this->auditLogService
            ->shouldNotReceive('createLog');

        $result = $this->supplierService->deactivateSupplier(
            $supplier,
            1,
            '127.0.0.1'
        );

        $this->assertFalse($result);
    }

    public function test_it_activates_supplier_and_records_audit_log()
    {
        $supplier = new Supplier([
            'name' => 'Supplier Uji',
            'is_active' => false,
        ]);
        $supplier->id = 7;

        $userId = 1;
        $ipAddress = '127.0.0.1';

        $this->supplierRepository
            ->shouldReceive('update')
            ->with($supplier, ['is_active' => true])
            ->once();

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once()
            ->with([
                'user_id' => $userId,
                'action' => 'Aktifkan Supplier',
                'description' => 'Mengaktifkan kembali supplier: Supplier Uji',
                'auditable_type' => Supplier::class,
                'auditable_id' => 7,
                'ip_address' => $ipAddress,
            ]);

        $result = $this->supplierService->activateSupplier(
            $supplier,
            $userId,
            $ipAddress
        );

        $this->assertTrue($result);
    }

    public function test_it_does_not_activate_an_already_active_supplier()
    {
        $supplier = new Supplier([
            'name' => 'Supplier Uji',
            'is_active' => true,
        ]);
        $supplier->id = 7;

        $this->supplierRepository
            ->shouldNotReceive('update');

        $this->auditLogService
            ->shouldNotReceive('createLog');

        $result = $this->supplierService->activateSupplier(
            $supplier,
            1,
            '127.0.0.1'
        );

        $this->assertFalse($result);
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
