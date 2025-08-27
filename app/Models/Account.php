<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Account extends Model
{
    use HasFactory;
    protected $fillable = [
        'game_id',
        'username',
        'password',
        'register_type',
        'price',
        'status',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        return $this->image_path
            ? Storage::url($this->image_path)
            : null;
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function attributes()
    {
        return $this->hasMany(AccountAttribute::class);
    }

    public function images()
    {
        return $this->hasMany(AccountImage::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
