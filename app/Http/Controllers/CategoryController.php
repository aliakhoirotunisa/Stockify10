<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Category;
use App\Models\AuditLog;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    // Menampilkan daftar kategori
    public function index()
    {
        $categories = $this->categoryService->getAllCategories();

        return view('categories.index', compact('categories'));
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:1000',
        ]);

        $category = $this->categoryService->createCategory($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Tambah Kategori',
            'description' => 'Menambahkan kategori ' . $category->name,
            'auditable_type' => Category::class,
            'auditable_id' => $category->id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Memperbarui kategori
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'description' => 'nullable|string|max:1000',
        ]);

        $oldName = $category->name;

        $this->categoryService->updateCategory($category, $validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Edit Kategori',
            'description' => 'Mengubah kategori ' . $oldName . ' menjadi ' . $category->name,
            'auditable_type' => Category::class,
            'auditable_id' => $category->id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy(Request $request, Category $category)
    {
        // Jangan hapus kategori yang masih digunakan produk
        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori masih digunakan oleh produk dan tidak dapat dihapus.');
        }

        $categoryName = $category->name;
        $categoryId = $category->id;

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Hapus Kategori',
            'description' => 'Menghapus kategori ' . $categoryName,
            'auditable_type' => Category::class,
            'auditable_id' => $categoryId,
            'ip_address' => $request->ip(),
        ]);

        $this->categoryService->deleteCategory($category);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
