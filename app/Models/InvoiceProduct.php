<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProduct extends Model
{
    protected $fillable = [
        'item',
        'invoice_id',
        'discount',
        'price',
        'shipping',
        'quantity',
        'wholesale_price',
    ];


    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
