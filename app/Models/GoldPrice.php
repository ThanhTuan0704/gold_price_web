<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoldPrice extends Model
{
    use HasFactory;

    protected $table = 'goldprice';

    protected $fillable = [
        'type',
        'name',
        'price',
        'unit',
        'note',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'integer',
        'sort_order' => 'integer',
    ];
}

