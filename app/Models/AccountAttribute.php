<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountAttribute extends Model
{
    protected $fillable = ['account_id', 'attribute_name', 'attribute_value'];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
