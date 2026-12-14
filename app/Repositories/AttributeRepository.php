<?php

namespace App\Repositories;

use App\Models\Attribute;

class AttributeRepository
{
    // Mengambil seluruh data atribut
    public function getAll()
    {
        return Attribute::withCount('products')
            ->orderBy('name')
            ->get();
    }

    // Mengambil atribut berdasarkan ID
    public function findById($id)
    {
        return Attribute::findOrFail($id);
    }

    // Mengambil atribut berdasarkan nama
    public function findByName($name)
    {
        return Attribute::where('name', $name)->first();
    }

    // Menambahkan atribut
    public function create(array $data)
    {
        return Attribute::create($data);
    }

    // Memperbarui atribut
    public function update(Attribute $attribute, array $data)
    {
        $attribute->update($data);

        return $attribute;
    }

    // Menghapus atribut
    public function delete(Attribute $attribute)
    {
        return $attribute->delete();
    }
}
