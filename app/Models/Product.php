<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_material',
        'product_type', // <-- Tetap di sini
        'list_price',
        'cost_price',
        'notes',
        'image_url',
        'kategori',    // <-- TAMBAHKAN INI
        'referensi'    // <-- TAMBAHKAN INI
    ];

    /**
     * Memberi tahu Laravel untuk otomatis 
     * mengubah JSON -> array dan array -> JSON.
     */
    protected $casts = [
        'product_type' => 'array', // <-- TAMBAHKAN INI
    ];
}