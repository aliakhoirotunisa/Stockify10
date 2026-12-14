<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\Product;
use App\Services\ProductService;
use App\Repositories\ProductRepository;
use App\Services\CategoryService;
use App\Services\AttributeService;
use App\Services\AuditLogService;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProductServiceTest extends TestCase
{
    private function createProductService(
        $repository,
        $categoryService = null,
        $attributeService = null,
        $auditLogService = null
    ): ProductService {
        return new ProductService(
            $repository,
            $categoryService ?? $this->createMock(CategoryService::class),
            $attributeService ?? $this->createMock(AttributeService::class),
            $auditLogService ?? $this->createMock(AuditLogService::class)
        );
    }

    /**
     * Menguji pengambilan seluruh produk.
     */
    public function test_it_returns_all_products_from_repository(): void
    {
        $expectedProducts = collect([
            (object) ['id' => 1, 'name' => 'Produk Uji'],
            (object) ['id' => 2, 'name' => 'Produk Kedua'],
        ]);

        $repository = $this->createMock(ProductRepository::class);

        $repository->expects($this->once())
            ->method('getAll')
            ->willReturn($expectedProducts);

        $service = $this->createProductService($repository);

        $result = $service->getAllProducts();

        $this->assertSame($expectedProducts, $result);
        $this->assertCount(2, $result);
    }

    /**
     * Menguji pengambilan produk berdasarkan ID.
     */
    public function test_it_returns_product_by_id_from_repository(): void
    {
        $expectedProduct = (object) [
            'id' => 1,
            'name' => 'Produk Uji',
        ];

        $repository = $this->createMock(ProductRepository::class);

        $repository->expects($this->once())
            ->method('findById')
            ->with(1)
            ->willReturn($expectedProduct);

        $service = $this->createProductService($repository);

        $result = $service->getProductById(1);

        $this->assertSame($expectedProduct, $result);
        $this->assertEquals(1, $result->id);
    }

    /**
     * Menguji pengambilan seluruh kategori.
     */
    public function test_it_returns_all_categories_from_category_service(): void
    {
        $expectedCategories = collect([
            (object) ['id' => 1, 'name' => 'Atasan'],
            (object) ['id' => 2, 'name' => 'ATK'],
        ]);

        $categoryService = $this->createMock(CategoryService::class);

        $categoryService->expects($this->once())
            ->method('getAllCategories')
            ->willReturn($expectedCategories);

        $service = $this->createProductService(
            $this->createMock(ProductRepository::class),
            $categoryService
        );

        $result = $service->getAllCategories();

        $this->assertSame($expectedCategories, $result);
        $this->assertCount(2, $result);
    }

    /**
     * Menguji proses tambah produk dan pencatatan audit log.
     */
    public function test_it_creates_product_and_records_audit_log(): void
    {
        $data = [
            'name' => 'Produk Tes Baru',
            'category_id' => 2,
            'sku' => 'TESTCREATE001',
            'size' => 'A4',
            'color' => 'Putih',
            'weight' => 1,
            'price' => 10000,
            'stock' => 5,
            'minimum_stock' => 1,
        ];

        $category = new Category();
        $category->id = 2;
        $category->name = 'ATK';

        $product = $this->getMockBuilder(Product::class)
            ->onlyMethods(['attributes'])
            ->getMock();

        $product->id = 99;
        $product->name = 'Produk Tes Baru';

        $attributeRelation = $this->createMock(BelongsToMany::class);

        $attributeRelation->expects($this->once())
            ->method('sync')
            ->with([
                1 => ['value' => 'A4'],
                2 => ['value' => 'Putih'],
                3 => ['value' => '1'],
            ]);

        $product->expects($this->once())
            ->method('attributes')
            ->willReturn($attributeRelation);

        $repository = $this->createMock(ProductRepository::class);
        $categoryService = $this->createMock(CategoryService::class);
        $attributeService = $this->createMock(AttributeService::class);
        $auditLogService = $this->createMock(AuditLogService::class);

        $categoryService->expects($this->once())
            ->method('getCategoryById')
            ->with(2)
            ->willReturn($category);

        $repository->expects($this->once())
            ->method('create')
            ->with([
                'name' => 'Produk Tes Baru',
                'category_id' => 2,
                'category' => 'ATK',
                'sku' => 'TESTCREATE001',
                'size' => 'A4',
                'color' => 'Putih',
                'price' => 10000,
                'stock' => 5,
                'minimum_stock' => 1,
            ])
            ->willReturn($product);

        $attributeService->expects($this->exactly(3))
            ->method('getAttributeByName')
            ->willReturnCallback(function ($attributeName) {
                $attribute = new Attribute();

                $attribute->id = match ($attributeName) {
                    'Ukuran' => 1,
                    'Warna' => 2,
                    'Berat' => 3,
                    default => null,
                };

                $attribute->name = $attributeName;

                return $attribute;
            });

        $auditLogService->expects($this->once())
            ->method('createLog')
            ->with($this->callback(function (array $log): bool {
                return $log['user_id'] === 1
                    && $log['action'] === 'Tambah Produk'
                    && $log['description'] === 'Menambahkan produk Produk Tes Baru'
                    && $log['auditable_id'] === 99;
            }));

        $service = $this->createProductService(
            $repository,
            $categoryService,
            $attributeService,
            $auditLogService
        );

        $result = $service->createProduct(
            $data,
            1,
            '127.0.0.1'
        );

        $this->assertSame($product, $result);
        $this->assertEquals('Produk Tes Baru', $result->name);
    }

    /**
     * Menguji proses edit produk dan pencatatan audit log.
     */
    public function test_it_updates_product_and_records_audit_log(): void
    {
        $data = [
            'name' => 'Produk Tes Edit',
            'category_id' => 2,
            'sku' => 'TESTUPDATE001',
            'size' => 'A4',
            'color' => 'Hitam',
            'weight' => 2,
            'price' => 15000,
            'stock' => 8,
            'minimum_stock' => 2,
        ];

        $category = new Category();
        $category->id = 2;
        $category->name = 'ATK';

        $product = $this->getMockBuilder(Product::class)
            ->onlyMethods(['attributes'])
            ->getMock();

        $product->id = 99;
        $product->name = 'Produk Lama';

        $attributeRelation = $this->createMock(BelongsToMany::class);

        $attributeRelation->expects($this->once())
            ->method('sync')
            ->with([
                1 => ['value' => 'A4'],
                2 => ['value' => 'Hitam'],
                3 => ['value' => '2'],
            ]);

        $product->expects($this->once())
            ->method('attributes')
            ->willReturn($attributeRelation);

        $repository = $this->createMock(ProductRepository::class);
        $categoryService = $this->createMock(CategoryService::class);
        $attributeService = $this->createMock(AttributeService::class);
        $auditLogService = $this->createMock(AuditLogService::class);

        $categoryService->expects($this->once())
            ->method('getCategoryById')
            ->with(2)
            ->willReturn($category);

        $repository->expects($this->once())
            ->method('update')
            ->with($product, [
                'name' => 'Produk Tes Edit',
                'category_id' => 2,
                'category' => 'ATK',
                'sku' => 'TESTUPDATE001',
                'size' => 'A4',
                'color' => 'Hitam',
                'price' => 15000,
                'stock' => 8,
                'minimum_stock' => 2,
            ])
            ->willReturnCallback(function ($updatedProduct, $updatedData) {
                $updatedProduct->name = $updatedData['name'];

                return $updatedProduct;
            });

        $attributeService->expects($this->exactly(3))
            ->method('getAttributeByName')
            ->willReturnCallback(function ($attributeName) {
                $attribute = new Attribute();

                $attribute->id = match ($attributeName) {
                    'Ukuran' => 1,
                    'Warna' => 2,
                    'Berat' => 3,
                    default => null,
                };

                $attribute->name = $attributeName;

                return $attribute;
            });

        $auditLogService->expects($this->once())
            ->method('createLog')
            ->with($this->callback(function (array $log): bool {
                return $log['user_id'] === 1
                    && $log['action'] === 'Edit Produk'
                    && $log['description'] === 'Memperbarui produk Produk Tes Edit'
                    && $log['auditable_id'] === 99;
            }));

        $service = $this->createProductService(
            $repository,
            $categoryService,
            $attributeService,
            $auditLogService
        );

        $result = $service->updateProduct(
            $product,
            $data,
            1,
            '127.0.0.1'
        );

        $this->assertSame($product, $result);
        $this->assertEquals('Produk Tes Edit', $result->name);
    }

    /**
     * Menguji proses hapus produk dan pencatatan audit log.
     */
    public function test_it_deletes_product_and_records_audit_log(): void
    {
        $product = new Product();
        $product->id = 99;
        $product->name = 'Produk Tes Hapus';

        $repository = $this->createMock(ProductRepository::class);
        $auditLogService = $this->createMock(AuditLogService::class);

        $auditLogService->expects($this->once())
            ->method('createLog')
            ->with($this->callback(function (array $log): bool {
                return $log['user_id'] === 1
                    && $log['action'] === 'Hapus Produk'
                    && $log['description'] === 'Menghapus produk Produk Tes Hapus'
                    && $log['auditable_id'] === 99
                    && $log['ip_address'] === '127.0.0.1';
            }));

        $repository->expects($this->once())
            ->method('delete')
            ->with($product)
            ->willReturn(true);

        $service = $this->createProductService(
            $repository,
            null,
            null,
            $auditLogService
        );

        $result = $service->deleteProduct(
            $product,
            1,
            '127.0.0.1'
        );

        $this->assertTrue($result);
    }
}
