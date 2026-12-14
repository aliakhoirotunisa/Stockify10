<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProductsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection()
    {
        return Product::with([
            'categoryRelation',
            'attributes'
        ])->get()->map(function ($product) {

            $attributes = $product->attributes->keyBy('name');

            return [
                'nama_produk' => $product->name,

                'kategori' => $product->categoryRelation->name
                    ?? $product->category,

                'sku' => $product->sku,

                'ukuran' => $attributes->get('Ukuran')?->pivot->value
                    ?? $product->size,

                'warna' => $attributes->get('Warna')?->pivot->value
                    ?? $product->color,

                'berat' => $attributes->get('Berat')?->pivot->value,

                'harga' => $product->price,

                'stok' => $product->stock,

                'stok_minimum' => $product->minimum_stock,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama Produk',
            'Kategori',
            'SKU',
            'Ukuran',
            'Warna',
            'Berat',
            'Harga',
            'Stok',
            'Stok Minimum',
        ];
    }
}
