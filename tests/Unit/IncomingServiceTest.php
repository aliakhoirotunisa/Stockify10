<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use App\Models\Incoming;
use App\Models\Product;
use App\Services\IncomingService;
use App\Services\AuditLogService;
use App\Repositories\IncomingRepository;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class IncomingServiceTest extends TestCase
{
    protected $incomingRepository;
    protected $auditLogService;
    protected $incomingService;

    protected function setUp(): void
    {
        parent::setUp();

        // Membuat tabel sementara di SQLite untuk pengujian.
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('sku')->nullable();
            $table->string('size')->nullable();
            $table->string('color')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('stock')->default(0);
            $table->integer('minimum_stock')->default(5);
            $table->timestamps();
        });

        Schema::create('incomings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->integer('quantity');
            $table->date('incoming_date')->nullable();
            $table->text('description')->nullable();
            $table->string('confirmation_status')->default('pending');
            $table->unsignedBigInteger('confirmed_by')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });

        $this->incomingRepository = Mockery::mock(
            IncomingRepository::class
        );

        $this->auditLogService = Mockery::mock(
            AuditLogService::class
        );

        $this->incomingService = new IncomingService(
            $this->incomingRepository,
            $this->auditLogService
        );
    }

    public function test_it_returns_all_incomings_from_repository()
    {
        $incomings = collect([
            new Incoming(),
            new Incoming(),
        ]);

        $this->incomingRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn($incomings);

        $result = $this->incomingService->getAllIncomings();

        $this->assertCount(2, $result);
    }

    public function test_it_returns_products_from_repository()
    {
        $products = collect([]);

        $this->incomingRepository
            ->shouldReceive('getProducts')
            ->once()
            ->andReturn($products);

        $result = $this->incomingService->getProducts();

        $this->assertSame($products, $result);
    }

    public function test_it_returns_suppliers_from_repository()
    {
        $suppliers = collect([]);

        $this->incomingRepository
            ->shouldReceive('getSuppliers')
            ->once()
            ->andReturn($suppliers);

        $result = $this->incomingService->getSuppliers();

        $this->assertSame($suppliers, $result);
    }

    public function test_it_prevents_confirming_already_confirmed_incoming()
    {
        $incoming = new Incoming([
            'confirmation_status' => 'confirmed',
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'Transaksi ini sudah dikonfirmasi sebelumnya.'
        );

        $this->incomingService->confirmIncoming(
            $incoming,
            1,
            '127.0.0.1'
        );
    }

    public function test_it_creates_incoming_with_pending_status()
    {
        $product = Product::create([
            'name' => 'Produk Uji',
            'category' => 'ATK',
            'sku' => 'INCOMING001',
            'price' => 10000,
            'stock' => 5,
            'minimum_stock' => 1,
        ]);

        $incoming = new Incoming([
            'product_id' => $product->id,
            'quantity' => 3,
            'incoming_date' => '2026-12-12',
            'confirmation_status' => 'pending',
        ]);

        $incoming->id = 1;

        $this->incomingRepository
            ->shouldReceive('create')
            ->once()
            ->andReturn($incoming);

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once();

        $result = $this->incomingService->createIncoming(
            [
                'product_id' => $product->id,
                'quantity' => 3,
                'incoming_date' => '2026-12-12',
            ],
            1,
            '127.0.0.1'
        );

        $this->assertSame('pending', $result->confirmation_status);
        $this->assertSame(1, $result->id);
    }

    public function test_it_confirms_incoming_and_increases_product_stock()
    {
        $product = Product::create([
            'name' => 'Produk Uji',
            'category' => 'ATK',
            'sku' => 'INCOMING002',
            'price' => 10000,
            'stock' => 5,
            'minimum_stock' => 1,
        ]);

        $incoming = Incoming::create([
            'product_id' => $product->id,
            'quantity' => 3,
            'incoming_date' => '2026-12-12',
            'confirmation_status' => 'pending',
        ]);

        $this->incomingRepository
            ->shouldReceive('findForUpdate')
            ->once()
            ->with($incoming->id)
            ->andReturn($incoming);

        $this->incomingRepository
            ->shouldReceive('findProductForUpdate')
            ->once()
            ->with($product->id)
            ->andReturn($product);

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once();

        $result = $this->incomingService->confirmIncoming(
            $incoming,
            1,
            '127.0.0.1'
        );

        $this->assertSame('confirmed', $result->confirmation_status);
        $this->assertSame(8, (int) $product->fresh()->stock);
        $this->assertNotNull($result->confirmed_at);
    }

    public function test_it_deletes_confirmed_incoming_and_adjusts_stock()
    {
        $product = Product::create([
            'name' => 'Produk Uji',
            'category' => 'ATK',
            'sku' => 'INCOMING003',
            'price' => 10000,
            'stock' => 8,
            'minimum_stock' => 1,
        ]);

        $incoming = Incoming::create([
            'product_id' => $product->id,
            'quantity' => 3,
            'incoming_date' => '2026-12-12',
            'confirmation_status' => 'confirmed',
        ]);

        $this->incomingRepository
            ->shouldReceive('findForUpdate')
            ->once()
            ->with($incoming->id)
            ->andReturn($incoming);

        $this->incomingRepository
            ->shouldReceive('findProductForUpdate')
            ->once()
            ->with($product->id)
            ->andReturn($product);

        $this->incomingRepository
            ->shouldReceive('delete')
            ->once()
            ->with($incoming)
            ->andReturnUsing(function ($model) {
                return $model->delete();
            });

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once();

        $result = $this->incomingService->deleteIncoming(
            $incoming,
            1,
            '127.0.0.1'
        );

        $this->assertTrue($result);
        $this->assertSame(5, (int) $product->fresh()->stock);
        $this->assertNull(Incoming::find($incoming->id));
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
