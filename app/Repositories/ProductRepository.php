<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository
{
    // Mengambil semua produk beserta kategori dan atribut
    public function getAll()
    {
        return Product::with([
            'categoryRelation',
            'attributes'
        ])->latest()->get();
    }

    // Mengambil satu produk berdasarkan ID
    public function findById($id)
    {
        return Product::with([
            'categoryRelation',
            'attributes'
        ])->findOrFail($id);
    }

    // Menyimpan produk baru
    public function create(array $data)
    {
        return Product::create($data);
    }

    // Memperbarui produk
    public function update(Product $product, array $data)
    {
        $product->update($data);

        return $product;
    }

    // Menghapus produk
    public function delete(Product $product)
    {
        return $product->delete();
    }
}