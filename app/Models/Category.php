<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'status'];

    public function categoryProducts()
    {
        return $this->hasMany(CategoryProduct::class);
    }

    // Lấy tất cả accounts trong category
    public function accounts()
    {
        return $this->categoryProducts()
            ->where('product_type', 'account');
    }

    // Lấy tất cả games trong category
    public function games()
    {
        return $this->hasMany(Game::class);
    }


    // Lấy tất cả blogs trong category
    public function blogs()
    {
        return $this->categoryProducts()
            ->where('product_type', 'blog');
    }
}
