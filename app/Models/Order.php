<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'payment_method',
        'subtotal',
        'total',
    ];
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
