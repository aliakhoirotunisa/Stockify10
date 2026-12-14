<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ReportExport implements WithMultipleSheets
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new ReportSummarySheet($this->data),
            new ReportProductsSheet($this->data['products']),
            new ReportIncomingSheet($this->data['incomings']),
            new ReportOutgoingSheet($this->data['outgoings']),
            new ReportOpnameSheet($this->data['opnames']),
        ];
    }
}

class ReportSummarySheet implements FromArray, WithHeadings, ShouldAutoSize
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function headings(): array
    {
        return ['Keterangan', 'Jumlah'];
    }

    public function array(): array
    {
        return [
            ['Total Produk', $this->data['totalProducts']],
            ['Total Stok', $this->data['totalStock']],
            ['Total Barang Masuk (Terkonfirmasi)', $this->data['totalIncoming']],
            ['Total Barang Keluar (Terkonfirmasi)', $this->data['totalOutgoing']],
            ['Total Stock Opname', $this->data['totalOpname']],
        ];
    }
}

class ReportProductsSheet implements FromArray, WithHeadings, ShouldAutoSize
{
    protected $products;

    public function __construct($products)
    {
        $this->products = $products;
    }

    public function headings(): array
    {
        return [
            'Nama Produk', 'Kategori', 'SKU', 'Stok', 'Stok Minimum',
            'Harga', 'Ukuran', 'Warna', 'Berat'
        ];
    }

    public function array(): array
    {
        return $this->products->map(function ($product) {
            $attributes = $product->attributes->keyBy('name');

            return [
                $product->name,
                $product->categoryRelation->name ?? $product->category,
                $product->sku,
                $product->stock,
                $product->minimum_stock,
                $product->price,
                $attributes->get('Ukuran')?->pivot->value ?? $product->size,
                $attributes->get('Warna')?->pivot->value ?? $product->color,
                $attributes->get('Berat')?->pivot->value,
            ];
        })->toArray();
    }
}

class ReportIncomingSheet implements FromArray, WithHeadings, ShouldAutoSize
{
    protected $incomings;

    public function __construct($incomings)
    {
        $this->incomings = $incomings;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Nama Produk', 'Supplier', 'Jumlah', 'Keterangan'];
    }

    public function array(): array
    {
        return $this->incomings->map(function ($item) {
            return [
                $item->incoming_date?->format('d-m-Y'),
                $item->product->name ?? '-',
                $item->supplier->name ?? '-',
                $item->quantity,
                $item->description,
            ];
        })->toArray();
    }
}

class ReportOutgoingSheet implements FromArray, WithHeadings, ShouldAutoSize
{
    protected $outgoings;

    public function __construct($outgoings)
    {
        $this->outgoings = $outgoings;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Nama Produk', 'Penerima', 'Jumlah', 'Keterangan'];
    }

    public function array(): array
    {
        return $this->outgoings->map(function ($item) {
            return [
                $item->outgoing_date?->format('d-m-Y'),
                $item->product->name ?? '-',
                $item->recipient,
                $item->quantity,
                $item->description,
            ];
        })->toArray();
    }
}

class ReportOpnameSheet implements FromArray, WithHeadings, ShouldAutoSize
{
    protected $opnames;

    public function __construct($opnames)
    {
        $this->opnames = $opnames;
    }

    public function headings(): array
    {
        return [
            'Tanggal', 'Nama Produk', 'Stok Sistem',
            'Stok Aktual', 'Selisih', 'Keterangan'
        ];
    }

    public function array(): array
    {
        return $this->opnames->map(function ($item) {
            return [
                $item->opname_date,
                $item->product->name ?? '-',
                $item->system_stock,
                $item->actual_stock,
                $item->difference,
                $item->description,
            ];
        })->toArray();
    }
}
