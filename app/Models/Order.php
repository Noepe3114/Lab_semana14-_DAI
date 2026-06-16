<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Habilitamos las columnas para que Laravel permita registrar la compra
    protected $fillable = [
        'product_id',
        'customer_name',
        'total',
        'status',
        'stripe_payment_id'
    ];

    // Opcional: Relación inversa con el modelo Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}