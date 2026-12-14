<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Category;
use App\Models\Attribute;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductsImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Cari kategori berdasarkan nama.
        // Jika belum ada, buat kategori baru.
        $categoryName = trim($row['kategori']);

        $category = Category::whereRaw(
            'LOWER(name) = ?',
            [strtolower($categoryName)]
        )->first();

        if (!$category) {
            $category = Category::create([
                'name' => $categoryName,
            ]);
        }

        // Ambil master atribut.
        $sizeAttribute = Attribute::firstOrCreate(
            ['name' => 'Ukuran'],
            ['type' => 'text']
        );

        $colorAttribute = Attribute::firstOrCreate(
            ['name' => 'Warna'],
            ['type' => 'text']
        );

        $weightAttribute = Attribute::firstOrCreate(
            ['name' => 'Berat'],
            ['type' => 'number']
        );

        $size = isset($row['ukuran'])
            ? trim((string) $row['ukuran'])
            : null;

        $color = isset($row['warna'])
            ? trim((string) $row['warna'])
            : null;

        $weight = $row['berat'] ?? null;

        // Simpan produk dan tetap isi kolom lama
        // agar fitur sebelumnya tetap kompatibel.
        $product = Product::create([
            'name' => $row['nama_produk'],
            'category' => $category->name,
            'category_id' => $category->id,
            'sku' => $row['sku'],
            'size' => $size,
            'color' => $color,
            'price' => $row['harga'],
            'stock' => $row['stok'],
            'minimum_stock' => $row['stok_minimum'],
        ]);

        // Hubungkan nilai atribut dengan produk.
        $attributeValues = [];

        if ($size !== null && $size !== '') {
            $attributeValues[$sizeAttribute->id] = [
                'value' => $size,
            ];
        }

        if ($color !== null && $color !== '') {
            $attributeValues[$colorAttribute->id] = [
                'value' => $color,
            ];
        }

        if ($weight !== null && $weight !== '') {
            $attributeValues[$weightAttribute->id] = [
                'value' => (string) $weight,
            ];
        }

        $product->attributes()->sync($attributeValues);

        return $product;
    }

    public function rules(): array
    {
        return [
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'ukuran' => 'nullable|string|max:50',
            'warna' => 'nullable|string|max:100',
            'berat' => 'nullable|numeric|min:0',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ];
    }
}
