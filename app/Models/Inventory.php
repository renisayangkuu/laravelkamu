<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'name',
        'category',
        'quantity',
        'location',
        'purchase_date',
        'price',
        'notes'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'price' => 'decimal:2'
    ];
}
