<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    // TAMBAHKAN ARRAY INI
    protected $fillable = [
        'name',
        'tin_npwp',
        'internal_ref',
        'currency_type',
        'contact_name',
        'email',
        'website',
        'bank_name',
        'payment_method',
        'payment_term',
        'npwp_file_url',
        'siup_nib_file_url',
        'status',
        'notes'
    ];
}