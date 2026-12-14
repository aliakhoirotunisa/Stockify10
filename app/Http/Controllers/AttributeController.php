<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Attribute;
use App\Models\AuditLog;
use App\Services\AttributeService;

class AttributeController extends Controller
{
    protected $attributeService;

    public function __construct(AttributeService $attributeService)
    {
        $this->attributeService = $attributeService;
    }

    // Nama atribut bawaan Stockify
    private function isSystemAttribute(Attribute $attribute)
    {
        return in_array($attribute->name, [
            'Ukuran',
            'Warna',
            'Berat',
        ], true);
    }

    // Menampilkan daftar atribut
    public function index()
    {
        $attributes = $this->attributeService->getAllAttributes();

        return view('attributes.index', compact('attributes'));
    }

    // Menambahkan atribut
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:attributes,name',
            'type' => 'required|in:text,number',
            'description' => 'nullable|string|max:1000',
        ]);

        $attribute = $this->attributeService->createAttribute($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Tambah Atribut',
            'description' => 'Menambahkan atribut ' . $attribute->name,
            'auditable_type' => Attribute::class,
            'auditable_id' => $attribute->id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('attributes.index')
            ->with('success', 'Atribut berhasil ditambahkan.');
    }

    // Memperbarui atribut
    public function update(Request $request, Attribute $attribute)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('attributes', 'name')->ignore($attribute->id),
            ],
            'type' => 'required|in:text,number',
            'description' => 'nullable|string|max:1000',
        ]);

        // Lindungi nama dan jenis data atribut bawaan
        if ($this->isSystemAttribute($attribute)) {
            if (
                $validated['name'] !== $attribute->name ||
                $validated['type'] !== $attribute->type
            ) {
                return redirect()->route('attributes.index')
                    ->with('error', 'Nama dan jenis data atribut bawaan Stockify tidak boleh diubah.');
            }
        }

        $oldName = $attribute->name;

        $this->attributeService->updateAttribute($attribute, $validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Edit Atribut',
            'description' => 'Mengubah atribut ' . $oldName . ' menjadi ' . $attribute->name,
            'auditable_type' => Attribute::class,
            'auditable_id' => $attribute->id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('attributes.index')
            ->with('success', 'Atribut berhasil diperbarui.');
    }

    // Menghapus atribut
    public function destroy(Request $request, Attribute $attribute)
    {
        // Atribut bawaan tidak boleh dihapus
        if ($this->isSystemAttribute($attribute)) {
            return redirect()->route('attributes.index')
                ->with('error', 'Atribut bawaan Stockify tidak boleh dihapus.');
        }

        // Lindungi atribut yang masih digunakan produk
        if ($attribute->products()->exists()) {
            return redirect()->route('attributes.index')
                ->with('error', 'Atribut masih digunakan produk dan tidak dapat dihapus.');
        }

        $attributeName = $attribute->name;

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Hapus Atribut',
            'description' => 'Menghapus atribut ' . $attributeName,
            'auditable_type' => Attribute::class,
            'auditable_id' => $attribute->id,
            'ip_address' => $request->ip(),
        ]);

        $this->attributeService->deleteAttribute($attribute);

        return redirect()->route('attributes.index')
            ->with('success', 'Atribut berhasil dihapus.');
    }
}
