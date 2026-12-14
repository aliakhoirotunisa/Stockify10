<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Memindahkan kategori lama ke tabel categories
        $categories = DB::table('products')
            ->select('category')
            ->whereNotNull('category')
            ->distinct()
            ->get();

        foreach ($categories as $item) {
            $categoryId = DB::table('categories')->insertGetId([
                'name' => trim($item->category),
                'description' => 'Dipindahkan dari data kategori produk lama.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('products')
                ->where('category', $item->category)
                ->update(['category_id' => $categoryId]);
        }

        // Membuat jenis atribut Ukuran, Warna, dan Berat
        $attributeNames = ['Ukuran', 'Warna', 'Berat'];

        foreach ($attributeNames as $name) {
            DB::table('attributes')->insert([
                'name' => $name,
                'type' => $name === 'Berat' ? 'number' : 'text',
                'description' => 'Atribut produk Stockify.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $sizeAttributeId = DB::table('attributes')
            ->where('name', 'Ukuran')
            ->value('id');

        $colorAttributeId = DB::table('attributes')
            ->where('name', 'Warna')
            ->value('id');

        // Memindahkan ukuran lama ke product_attributes
        $products = DB::table('products')->get();

        foreach ($products as $product) {
            if (!empty($product->size)) {
                DB::table('product_attributes')->insert([
                    'product_id' => $product->id,
                    'attribute_id' => $sizeAttributeId,
                    'value' => $product->size,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if (!empty($product->color)) {
                DB::table('product_attributes')->insert([
                    'product_id' => $product->id,
                    'attribute_id' => $colorAttributeId,
                    'value' => $product->color,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Data kategori dan atribut yang sudah dipindahkan
        // tidak dihapus otomatis agar tidak menghilangkan data.
    }
};
