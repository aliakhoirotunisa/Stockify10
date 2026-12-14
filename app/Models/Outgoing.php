<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outgoing extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'outgoing_date',
        'recipient',
        'description',
        'confirmation_status',
        'confirmed_by',
        'confirmed_at',
    ];

    protected $casts = [
        'outgoing_date' => 'date',
        'confirmed_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function confirmer()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}