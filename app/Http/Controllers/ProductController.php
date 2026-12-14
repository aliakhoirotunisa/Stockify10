<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Product;
use App\Services\ProductService;
use App\Exports\ProductsExport;
use App\Imports\ProductsImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;
use Throwable;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    // Menampilkan daftar produk
    public function index()
    {
        $products = $this->productService->getAllProducts();

        $categories = $this->productService->getAllCategories();

        return view('products.index', compact(
            'products',
            'categories'
        ));
    }

    // Menambahkan produk
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:255|unique:products,sku',
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:100',
            'weight' => 'nullable|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $this->productService->createProduct(
            $validated,
            auth()->id(),
            $request->ip()
        );

        return redirect('/products')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Export produk ke Excel
    public function export()
    {
        $this->productService->logProductExport(
            auth()->id(),
            request()->ip()
        );

        return Excel::download(
            new ProductsExport,
            'data-produk-stockify.xlsx'
        );
    }

    // Import produk dari Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            Excel::import(
                new ProductsImport,
                $request->file('file')
            );

            $this->productService->logProductImport(
                auth()->id(),
                $request->ip()
            );

            return redirect('/products')
                ->with('success', 'Data produk berhasil diimpor.');

        } catch (ExcelValidationException $e) {
            $messages = [];

            foreach ($e->failures() as $failure) {
                $messages[] = 'Baris ' . $failure->row()
                    . ' (' . $failure->attribute() . '): '
                    . implode(', ', $failure->errors());
            }

            return redirect('/products')
                ->withErrors($messages)
                ->withInput();

        } catch (Throwable $e) {
            Log::error('Import produk gagal.', [
                'user_id' => auth()->id(),
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return redirect('/products')
                ->withErrors([
                    'file' => 'Import gagal. Periksa kembali format dan isi file Excel atau CSV.',
                ]);
        }
    }

    // Menampilkan formulir edit produk
    public function edit(Product $product)
    {
        $product = $this->productService
            ->getProductById($product->id);

        $categories = $this->productService->getAllCategories();

        $attributeValues = $product->attributes
            ->pluck('pivot.value', 'name');

        return view('products.edit', compact(
            'product',
            'categories',
            'attributeValues'
        ));
    }

    // Memperbarui produk
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:100',
            'weight' => 'nullable|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $this->productService->updateProduct(
            $product,
            $validated,
            auth()->id(),
            $request->ip()
        );

        return redirect('/products')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk
    public function destroy(Product $product)
    {
        $this->productService->deleteProduct(
            $product,
            auth()->id(),
            request()->ip()
        );

        return redirect('/products')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
