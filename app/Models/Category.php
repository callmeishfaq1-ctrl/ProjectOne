<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Mass Assignment Error se bachne ke liye
    protected $guarded = [];

    // Relationship: Is category ka baap kaun hai? (Parent)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Relationship: Is category ke bache kaun hain? (Sub-categories)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Relationship: Is category ke products
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    
}