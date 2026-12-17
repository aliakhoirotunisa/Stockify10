<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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

    // Menampilkan daftar produk.
    public function index()
    {
        $products = $this->productService->getAllProducts();
        $categories = $this->productService->getAllCategories();

        return view('products.index', compact(
            'products',
            'categories'
        ));
    }

    // Menambahkan produk.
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
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        // Menyimpan foto produk.
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $this->productService->createProduct(
            $validated,
            auth()->id(),
            $request->ip()
        );

        return redirect('/products')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Export produk ke Excel.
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

    // Export produk ke CSV.
    public function exportCsv()
    {
        $this->productService->logProductExport(
            auth()->id(),
            request()->ip()
        );

        return Excel::download(
            new ProductsExport,
            'data-produk-stockify.csv',
            \Maatwebsite\Excel\Excel::CSV
        );
    }

    // Import produk dari Excel atau CSV.
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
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

    // Menampilkan formulir edit produk.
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

    // Memperbarui produk, mengganti foto, atau menghapus foto.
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
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ]);

        $oldImage = $product->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        } elseif ($request->boolean('remove_image')) {
            $validated['image'] = null;
        }

        $this->productService->updateProduct(
            $product,
            $validated,
            auth()->id(),
            $request->ip()
        );

        if (
            $oldImage &&
            array_key_exists('image', $validated) &&
            $validated['image'] !== $oldImage
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect('/products')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menonaktifkan produk tanpa menghapus riwayat transaksi.
    public function deactivate(Product $product)
    {
        $this->productService->deactivateProduct(
            $product,
            auth()->id(),
            request()->ip()
        );

        return redirect('/products')
            ->with('success', 'Produk berhasil dinonaktifkan. Riwayat transaksi tetap tersimpan.');
    }

    // Mengaktifkan kembali produk.
    public function activate(Product $product)
    {
        $this->productService->activateProduct(
            $product,
            auth()->id(),
            request()->ip()
        );

        return redirect('/products')
            ->with('success', 'Produk berhasil diaktifkan kembali.');
    }
}
