<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderLine extends Model
{
    use HasFactory;

    public $timestamps = false; // Kita tidak pakai timestamps di tabel ini

    protected $fillable = [
        'purchase_order_id',
        'product_id',
        'description',
        'quantity',
        'price_unit',
        'price_subtotal',
        'expected_delivery_date',
    ];

    // Relasi: Satu item line dimiliki oleh satu Produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi: Satu item line dimiliki oleh satu PurchaseOrder
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
}