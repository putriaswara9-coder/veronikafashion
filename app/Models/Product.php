<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [

        'nama_produk',
        'category_id',
        'harga',
        'stok',
        'deskripsi',
        'gambar'

    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Accessor for consistent column naming
    public function getStockAttribute()
    {
        return $this->attributes['stok'] ?? 0;
    }
}