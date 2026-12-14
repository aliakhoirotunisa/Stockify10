<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use App\Models\Outgoing;
use App\Models\Product;
use App\Services\OutgoingService;
use App\Services\AuditLogService;
use App\Repositories\OutgoingRepository;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OutgoingServiceTest extends TestCase
{
    protected $outgoingRepository;
    protected $auditLogService;
    protected $outgoingService;

    protected function setUp(): void
    {
        parent::setUp();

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

        Schema::create('outgoings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity');
            $table->date('outgoing_date')->nullable();
            $table->string('recipient')->nullable();
            $table->text('description')->nullable();
            $table->string('confirmation_status')->default('pending');
            $table->unsignedBigInteger('confirmed_by')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });

        $this->outgoingRepository = Mockery::mock(
            OutgoingRepository::class
        );

        $this->auditLogService = Mockery::mock(
            AuditLogService::class
        );

        $this->outgoingService = new OutgoingService(
            $this->outgoingRepository,
            $this->auditLogService
        );
    }

    public function test_it_returns_all_outgoings_from_repository()
    {
        $outgoings = collect([
            new Outgoing(),
            new Outgoing(),
        ]);

        $this->outgoingRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn($outgoings);

        $result = $this->outgoingService->getAllOutgoings();

        $this->assertCount(2, $result);
    }

    public function test_it_returns_products_from_repository()
    {
        $products = collect([]);

        $this->outgoingRepository
            ->shouldReceive('getProducts')
            ->once()
            ->andReturn($products);

        $result = $this->outgoingService->getProducts();

        $this->assertSame($products, $result);
    }

    public function test_it_prevents_confirming_already_confirmed_outgoing()
    {
        $outgoing = new Outgoing([
            'confirmation_status' => 'confirmed',
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'Transaksi ini sudah dikonfirmasi sebelumnya.'
        );

        $this->outgoingService->confirmOutgoing(
            $outgoing,
            1,
            '127.0.0.1'
        );
    }

    public function test_it_prevents_confirmation_when_stock_is_insufficient()
    {
        $outgoing = new Outgoing([
            'confirmation_status' => 'pending',
            'product_id' => 1,
            'quantity' => 10,
            'recipient' => 'Penerima Uji',
        ]);

        $outgoing->id = 1;

        $lockedOutgoing = Mockery::mock(Outgoing::class);

        $lockedOutgoing->shouldReceive('getAttribute')
            ->with('confirmation_status')
            ->andReturn('pending');

        $lockedOutgoing->shouldReceive('getAttribute')
            ->with('product_id')
            ->andReturn(1);

        $lockedOutgoing->shouldReceive('getAttribute')
            ->with('quantity')
            ->andReturn(10);

        $this->outgoingRepository
            ->shouldReceive('findForUpdate')
            ->with(1)
            ->once()
            ->andReturn($lockedOutgoing);

        $product = Mockery::mock(Product::class);

        $product->shouldReceive('getAttribute')
            ->with('stock')
            ->andReturn(5);

        $this->outgoingRepository
            ->shouldReceive('findProductForUpdate')
            ->with(1)
            ->once()
            ->andReturn($product);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'Stok tidak mencukupi untuk mengonfirmasi barang keluar.'
        );

        $this->outgoingService->confirmOutgoing(
            $outgoing,
            1,
            '127.0.0.1'
        );
    }

    public function test_it_creates_outgoing_with_pending_status()
    {
        $product = Product::create([
            'name' => 'Produk Uji',
            'category' => 'ATK',
            'sku' => 'OUTGOING001',
            'price' => 10000,
            'stock' => 8,
            'minimum_stock' => 1,
        ]);

        $outgoing = new Outgoing([
            'product_id' => $product->id,
            'quantity' => 2,
            'outgoing_date' => '2026-12-12',
            'recipient' => 'Penerima Uji',
            'confirmation_status' => 'pending',
        ]);

        $outgoing->id = 1;

        $this->outgoingRepository
            ->shouldReceive('create')
            ->once()
            ->andReturn($outgoing);

        $this->outgoingRepository
            ->shouldReceive('getProductById')
            ->once()
            ->with($product->id)
            ->andReturn($product);

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once();

        $result = $this->outgoingService->createOutgoing(
            [
                'product_id' => $product->id,
                'quantity' => 2,
                'outgoing_date' => '2026-12-12',
                'recipient' => 'Penerima Uji',
            ],
            1,
            '127.0.0.1'
        );

        $this->assertSame('pending', $result->confirmation_status);
        $this->assertSame(1, $result->id);
        $this->assertSame(8, (int) $product->fresh()->stock);
    }

    public function test_it_confirms_outgoing_and_decreases_product_stock()
    {
        $product = Product::create([
            'name' => 'Produk Uji',
            'category' => 'ATK',
            'sku' => 'OUTGOING002',
            'price' => 10000,
            'stock' => 8,
            'minimum_stock' => 1,
        ]);

        $outgoing = Outgoing::create([
            'product_id' => $product->id,
            'quantity' => 3,
            'outgoing_date' => '2026-12-12',
            'recipient' => 'Penerima Uji',
            'confirmation_status' => 'pending',
        ]);

        $this->outgoingRepository
            ->shouldReceive('findForUpdate')
            ->once()
            ->with($outgoing->id)
            ->andReturn($outgoing);

        $this->outgoingRepository
            ->shouldReceive('findProductForUpdate')
            ->once()
            ->with($product->id)
            ->andReturn($product);

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once();

        $result = $this->outgoingService->confirmOutgoing(
            $outgoing,
            1,
            '127.0.0.1'
        );

        $this->assertSame('confirmed', $result->confirmation_status);
        $this->assertSame(5, (int) $product->fresh()->stock);
        $this->assertNotNull($result->confirmed_at);
    }

    public function test_it_deletes_confirmed_outgoing_and_restores_stock()
    {
        $product = Product::create([
            'name' => 'Produk Uji',
            'category' => 'ATK',
            'sku' => 'OUTGOING003',
            'price' => 10000,
            'stock' => 5,
            'minimum_stock' => 1,
        ]);

        $outgoing = Outgoing::create([
            'product_id' => $product->id,
            'quantity' => 3,
            'outgoing_date' => '2026-12-12',
            'recipient' => 'Penerima Uji',
            'confirmation_status' => 'confirmed',
        ]);

        $this->outgoingRepository
            ->shouldReceive('findForUpdate')
            ->once()
            ->with($outgoing->id)
            ->andReturn($outgoing);

        $this->outgoingRepository
            ->shouldReceive('findProductForUpdate')
            ->once()
            ->with($product->id)
            ->andReturn($product);

        $this->outgoingRepository
            ->shouldReceive('delete')
            ->once()
            ->with($outgoing)
            ->andReturnUsing(function ($model) {
                return $model->delete();
            });

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once();

        $result = $this->outgoingService->deleteOutgoing(
            $outgoing,
            1,
            '127.0.0.1'
        );

        $this->assertTrue($result);
        $this->assertSame(8, (int) $product->fresh()->stock);
        $this->assertNull(Outgoing::find($outgoing->id));
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
