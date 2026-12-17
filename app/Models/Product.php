<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'category_id',
        'sku',
        'size',
        'color',
        'price',
        'stock',
        'minimum_stock',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relasi ke kategori
    public function categoryRelation()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Relasi ke atribut ukuran, warna, dan berat
    public function attributes()
    {
        return $this->belongsToMany(Attribute::class, 'product_attributes')
            ->withPivot('value')
            ->withTimestamps();
    }

    // Relasi ke barang masuk
    public function incomings()
    {
        return $this->hasMany(Incoming::class);
    }

    // Relasi ke barang keluar
    public function outgoings()
    {
        return $this->hasMany(Outgoing::class);
    }
}
