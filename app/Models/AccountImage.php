<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountImage extends Model
{
    protected $fillable = ['account_id', 'image_path', 'caption'];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
