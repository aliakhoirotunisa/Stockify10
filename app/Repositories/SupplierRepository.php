<?php

namespace App\Repositories;

use App\Models\Supplier;

class SupplierRepository
{
    // Mengambil semua data supplier
    public function getAll()
    {
        return Supplier::latest()->get();
    }

    // Mengambil satu supplier berdasarkan ID
    public function findById($id)
    {
        return Supplier::findOrFail($id);
    }

    // Menyimpan supplier baru
    public function create(array $data)
    {
        return Supplier::create($data);
    }

    // Memperbarui data supplier
    public function update(Supplier $supplier, array $data)
    {
        $supplier->update($data);

        return $supplier;
    }

    // Menghapus supplier
    public function delete(Supplier $supplier)
    {
        return $supplier->delete();
    }
}
