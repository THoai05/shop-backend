<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'product_type',
        'product_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Polymorphic-like: tuỳ theo product_type
    public function product()
    {
        switch ($this->product_type) {
            case 'account':
                return $this->belongsTo(Account::class, 'product_id');
            case 'game':
                return $this->belongsTo(Game::class, 'product_id');
            case 'blog':
                return $this->belongsTo(Blog::class, 'product_id');
            default:
                return null;
        }
    }
}
