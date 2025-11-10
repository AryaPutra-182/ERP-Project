<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

   protected $fillable = [
    'name',
    'partner_id',
    'vendor_reference',
    'po_date', // <-- TAMBAHKAN INI
    'currency',
    'shipping_location', // <-- TAMBAHKAN INI
    'order_deadline',
    'notes',
    'total_amount',
    'status',
];

    // Relasi: Satu RFQ dimiliki oleh satu Partner
    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    // Relasi: Satu RFQ memiliki BANYAK item (lines)
    public function lines()
    {
        return $this->hasMany(PurchaseOrderLine::class);
    }
}