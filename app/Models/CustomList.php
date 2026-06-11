<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomList extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description'];

    // Relación: Una lista puede tener muchos productos
    public function products()
    {
        return $this->belongsToMany(Product::class, 'custom_list_product')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}