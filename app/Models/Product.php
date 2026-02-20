<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Deben ser los mismos nombres que en tu migración
    protected $fillable = [
        'name', 
        'category', 
        'price', 
        'image', 
        'description', 
        'is_available'
    ];
}