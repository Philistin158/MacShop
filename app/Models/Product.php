<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image_path'
    ];

    /**
     * Relation N:1 avec Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relation 1:N avec Comment
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
