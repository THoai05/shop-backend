<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'account_id',
        'quantity',
        'price',
        // các trường khác nếu có
    ];
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
