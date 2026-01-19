<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
protected $fillable = [
    'category_id', 
    'name', 
    'slug', 
    'description', 
    'price', 
    'stock_quantity', 
    'image_url', // Mis à jour ici
    'is_active'
];
    public function category() { return $this->belongsTo(Category::class); }
    public function reviews() { return $this->hasMany(Review::class); }
}
