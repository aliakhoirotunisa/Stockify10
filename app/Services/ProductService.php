<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\DB;

class ProductService
{
    protected $productRepository;
    protected $categoryService;
    protected $attributeService;
    protected $auditLogService;

    public function __construct(
        ProductRepository $productRepository,
        CategoryService $categoryService,
        AttributeService $attributeService,
        AuditLogService $auditLogService
    ) {
        $this->productRepository = $productRepository;
        $this->categoryService = $categoryService;
        $this->attributeService = $attributeService;
        $this->auditLogService = $auditLogService;
    }

    // Mengambil seluruh produk, termasuk produk nonaktif.
    public function getAllProducts()
    {
        return $this->productRepository->getAll();
    }

    // Mengambil seluruh kategori untuk form produk.
    public function getAllCategories()
    {
        return $this->categoryService->getAllCategories();
    }

    // Mengambil produk berdasarkan ID.
    public function getProductById($id)
    {
        return $this->productRepository->findById($id);
    }

    // Menambahkan produk.
    public function createProduct(array $data, $userId, $ipAddress)
    {
        return DB::transaction(function () use ($data, $userId, $ipAddress) {

            $category = $this->categoryService
                ->getCategoryById($data['category_id']);

            $product = $this->productRepository->create([
                'name' => $data['name'],
                'category_id' => $category->id,
                'category' => $category->name,
                'sku' => $data['sku'],
                'size' => $data['size'] ?? null,
                'color' => $data['color'] ?? null,
                'price' => $data['price'],
                'stock' => $data['stock'],
                'minimum_stock' => $data['minimum_stock'],
                'image' => $data['image'] ?? null,
                'is_active' => true,
            ]);

            $this->syncProductAttributes($product, $data);

            $this->writeAuditLog(
                $userId,
                $ipAddress,
                'Tambah Produk',
                'Menambahkan produk ' . $product->name,
                $product
            );

            return $product;
        });
    }

    // Memperbarui produk.
    public function updateProduct(
        Product $product,
        array $data,
        $userId,
        $ipAddress
    ) {
        return DB::transaction(function () use (
            $product,
            $data,
            $userId,
            $ipAddress
        ) {
            $category = $this->categoryService
                ->getCategoryById($data['category_id']);

            $this->productRepository->update($product, [
                'name' => $data['name'],
                'category_id' => $category->id,
                'category' => $category->name,
                'sku' => $data['sku'],
                'size' => $data['size'] ?? null,
                'color' => $data['color'] ?? null,
                'price' => $data['price'],
                'stock' => $data['stock'],
                'minimum_stock' => $data['minimum_stock'],
                'image' => array_key_exists('image', $data)
                    ? $data['image']
                    : $product->image,
            ]);

            $this->syncProductAttributes($product, $data);

            $this->writeAuditLog(
                $userId,
                $ipAddress,
                'Edit Produk',
                'Memperbarui produk ' . $product->name,
                $product
            );

            return $product;
        });
    }

    // Menonaktifkan produk tanpa menghapus data dan riwayat transaksi.
    public function deactivateProduct(Product $product, $userId, $ipAddress)
    {
        return DB::transaction(function () use (
            $product,
            $userId,
            $ipAddress
        ) {
            $product = $this->productRepository
                ->findById($product->id);

            if (!$product->is_active) {
                throw new \RuntimeException(
                    'Produk sudah dalam keadaan nonaktif.'
                );
            }

            $this->productRepository->update($product, [
                'is_active' => false,
            ]);

            $this->writeAuditLog(
                $userId,
                $ipAddress,
                'Nonaktifkan Produk',
                'Menonaktifkan produk ' . $product->name,
                $product
            );

            return $product;
        });
    }

    // Mengaktifkan kembali produk yang sebelumnya dinonaktifkan.
    public function activateProduct(Product $product, $userId, $ipAddress)
    {
        return DB::transaction(function () use (
            $product,
            $userId,
            $ipAddress
        ) {
            $product = $this->productRepository
                ->findById($product->id);

            if ($product->is_active) {
                throw new \RuntimeException(
                    'Produk sudah dalam keadaan aktif.'
                );
            }

            $this->productRepository->update($product, [
                'is_active' => true,
            ]);

            $this->writeAuditLog(
                $userId,
                $ipAddress,
                'Aktifkan Produk',
                'Mengaktifkan kembali produk ' . $product->name,
                $product
            );

            return $product;
        });
    }

    // Mencatat aktivitas export produk.
    public function logProductExport($userId, $ipAddress)
    {
        $this->writeAuditLog(
            $userId,
            $ipAddress,
            'Export Produk',
            'Mengunduh data produk ke Excel.'
        );
    }

    // Mencatat aktivitas import produk.
    public function logProductImport($userId, $ipAddress)
    {
        $this->writeAuditLog(
            $userId,
            $ipAddress,
            'Import Produk',
            'Mengimpor data produk dari file Excel.'
        );
    }

    // Menyimpan atribut Ukuran, Warna, dan Berat.
    private function syncProductAttributes(Product $product, array $data)
    {
        $mapping = [
            'Ukuran' => 'size',
            'Warna' => 'color',
            'Berat' => 'weight',
        ];

        $syncData = [];

        foreach ($mapping as $attributeName => $fieldName) {
            $attribute = $this->attributeService
                ->getAttributeByName($attributeName);

            if (!$attribute) {
                throw new \RuntimeException(
                    'Atribut ' . $attributeName . ' belum tersedia.'
                );
            }

            $value = $data[$fieldName] ?? null;

            if ($value !== null && $value !== '') {
                $syncData[$attribute->id] = [
                    'value' => (string) $value,
                ];
            }
        }

        $product->attributes()->sync($syncData);
    }

    // Fungsi pencatatan audit log.
    private function writeAuditLog(
        $userId,
        $ipAddress,
        $action,
        $description,
        Product $product = null
    ) {
        $this->auditLogService->createLog([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'auditable_type' => $product ? Product::class : null,
            'auditable_id' => $product ? $product->id : null,
            'ip_address' => $ipAddress,
        ]);
    }
}
