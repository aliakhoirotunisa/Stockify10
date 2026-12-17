<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Product;
use App\Models\StockOpname;
use App\Services\StockOpnameService;
use App\Services\AuditLogService;
use App\Repositories\StockOpnameRepository;
use Illuminate\Validation\ValidationException;

class StockOpnameServiceTest extends TestCase
{
    private function createStockOpnameService(
        $repository,
        $auditLogService = null
    ): StockOpnameService {
        return new StockOpnameService(
            $repository,
            $auditLogService ?? $this->createMock(AuditLogService::class)
        );
    }

    public function test_it_returns_all_opnames_from_repository(): void
    {
        $expectedOpnames = collect([
            (object) ['id' => 1, 'difference' => 2],
            (object) ['id' => 2, 'difference' => -1],
        ]);

        $repository = $this->createMock(StockOpnameRepository::class);

        $repository->expects($this->once())
            ->method('getAll')
            ->willReturn($expectedOpnames);

        $service = $this->createStockOpnameService($repository);

        $result = $service->getAllOpnames();

        $this->assertSame($expectedOpnames, $result);
        $this->assertCount(2, $result);
    }

    public function test_it_returns_products_from_repository(): void
    {
        $expectedProducts = collect([
            (object) ['id' => 1, 'name' => 'Kemeja Casual'],
            (object) ['id' => 2, 'name' => 'Kaos Polos'],
        ]);

        $repository = $this->createMock(StockOpnameRepository::class);

        $repository->expects($this->once())
            ->method('getProducts')
            ->willReturn($expectedProducts);

        $service = $this->createStockOpnameService($repository);

        $result = $service->getProducts();

        $this->assertSame($expectedProducts, $result);
        $this->assertCount(2, $result);
    }

    public function test_it_creates_opname_updates_product_stock_and_records_audit_log(): void
    {
        $data = [
            'product_id' => 1,
            'actual_stock' => 15,
            'opname_date' => '2026-12-12',
            'description' => 'Pemeriksaan stok rutin',
        ];

        $product = $this->getMockBuilder(Product::class)
            ->onlyMethods(['update'])
            ->getMock();

        $product->id = 1;
        $product->name = 'Produk Uji';
        $product->stock = 10;
        $product->is_active = true;

        $opname = new StockOpname();
        $opname->id = 99;

        $repository = $this->createMock(StockOpnameRepository::class);
        $auditLogService = $this->createMock(AuditLogService::class);

        $repository->expects($this->once())
            ->method('findProductForUpdate')
            ->with(1)
            ->willReturn($product);

        $repository->expects($this->once())
            ->method('create')
            ->with([
                'product_id' => 1,
                'system_stock' => 10,
                'actual_stock' => 15,
                'difference' => 5,
                'opname_date' => '2026-12-12',
                'description' => 'Pemeriksaan stok rutin',
            ])
            ->willReturn($opname);

        $product->expects($this->once())
            ->method('update')
            ->with(['stock' => 15])
            ->willReturn(true);

        $auditLogService->expects($this->once())
            ->method('createLog')
            ->with($this->callback(function (array $log): bool {
                return $log['user_id'] === 1
                    && $log['action'] === 'Stock Opname'
                    && $log['description'] ===
                        'Melakukan pemeriksaan stok produk Produk Uji. Stok sistem: 10, stok aktual: 15, selisih: 5'
                    && $log['auditable_type'] === StockOpname::class
                    && $log['auditable_id'] === 99
                    && $log['ip_address'] === '127.0.0.1';
            }));

        $service = $this->createStockOpnameService(
            $repository,
            $auditLogService
        );

        $result = $service->createOpname(
            $data,
            1,
            '127.0.0.1'
        );

        $this->assertSame($opname, $result);
    }

    public function test_it_handles_negative_stock_difference(): void
    {
        $data = [
            'product_id' => 1,
            'actual_stock' => 15,
            'opname_date' => '2026-12-12',
            'description' => 'Penyesuaian stok',
        ];

        $product = $this->getMockBuilder(Product::class)
            ->onlyMethods(['update'])
            ->getMock();

        $product->id = 1;
        $product->name = 'Produk Uji';
        $product->stock = 20;
        $product->is_active = true;

        $opname = new StockOpname();
        $opname->id = 100;

        $repository = $this->createMock(StockOpnameRepository::class);
        $auditLogService = $this->createMock(AuditLogService::class);

        $repository->expects($this->once())
            ->method('findProductForUpdate')
            ->with(1)
            ->willReturn($product);

        $repository->expects($this->once())
            ->method('create')
            ->with($this->callback(function (array $record): bool {
                return $record['system_stock'] === 20
                    && $record['actual_stock'] === 15
                    && $record['difference'] === -5;
            }))
            ->willReturn($opname);

        $product->expects($this->once())
            ->method('update')
            ->with(['stock' => 15])
            ->willReturn(true);

        $auditLogService->expects($this->once())
            ->method('createLog');

        $service = $this->createStockOpnameService(
            $repository,
            $auditLogService
        );

        $result = $service->createOpname(
            $data,
            1,
            '127.0.0.1'
        );

        $this->assertSame($opname, $result);
    }

    public function test_it_rejects_stock_opname_for_inactive_product(): void
    {
        $data = [
            'product_id' => 1,
            'actual_stock' => 15,
            'opname_date' => '2026-12-12',
            'description' => 'Pengujian produk nonaktif',
        ];

        $product = new Product();
        $product->id = 1;
        $product->name = 'Produk Nonaktif';
        $product->stock = 10;
        $product->is_active = false;

        $repository = $this->createMock(StockOpnameRepository::class);
        $auditLogService = $this->createMock(AuditLogService::class);

        $repository->expects($this->once())
            ->method('findProductForUpdate')
            ->with(1)
            ->willReturn($product);

        $repository->expects($this->never())
            ->method('create');

        $auditLogService->expects($this->never())
            ->method('createLog');

        $service = $this->createStockOpnameService(
            $repository,
            $auditLogService
        );

        try {
            $service->createOpname(
                $data,
                1,
                '127.0.0.1'
            );

            $this->fail('Produk nonaktif seharusnya ditolak.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey(
                'product_id',
                $exception->errors()
            );

            $this->assertSame(
                'Produk sudah dinonaktifkan dan tidak dapat digunakan untuk Stock Opname.',
                $exception->errors()['product_id'][0]
            );
        }
    }
}
