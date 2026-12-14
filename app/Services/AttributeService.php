<?php

namespace App\Services;

use App\Models\Attribute;
use App\Repositories\AttributeRepository;

class AttributeService
{
    protected $attributeRepository;

    public function __construct(AttributeRepository $attributeRepository)
    {
        $this->attributeRepository = $attributeRepository;
    }

    // Mengambil seluruh data atribut
    public function getAllAttributes()
    {
        return $this->attributeRepository->getAll();
    }

    // Mengambil atribut berdasarkan ID
    public function getAttributeById($id)
    {
        return $this->attributeRepository->findById($id);
    }

    // Mengambil atribut berdasarkan nama
    public function getAttributeByName($name)
    {
        return $this->attributeRepository->findByName($name);
    }

    // Menambahkan atribut
    public function createAttribute(array $data)
    {
        return $this->attributeRepository->create($data);
    }

    // Memperbarui atribut
    public function updateAttribute(Attribute $attribute, array $data)
    {
        return $this->attributeRepository->update($attribute, $data);
    }

    // Menghapus atribut
    public function deleteAttribute(Attribute $attribute)
    {
        return $this->attributeRepository->delete($attribute);
    }
}
