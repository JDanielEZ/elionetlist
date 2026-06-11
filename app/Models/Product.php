<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price'];

    // Relación: Un producto puede estar en muchas listas
    public function customLists()
    {
        return $this->belongsToMany(CustomList::class, 'custom_list_product')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}