<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_path',
        'alt_text',
        'is_main',
        'sort_order'
    ];

    protected $casts = [
        'is_main' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = [
        'image_url',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Get full image URL
    public function getImageUrlAttribute()
    {
        if ($this->image_path) {
            return Storage::url($this->image_path);
        }
        return asset('images/placeholder-product.jpg');
    }

    // Get image file name
    public function getImageNameAttribute()
    {
        if ($this->image_path) {
            return basename($this->image_path);
        }
        return null;
    }

    // Check if image exists in storage
    public function getImageExistsAttribute()
    {
        if ($this->image_path) {
            return Storage::disk('public')->exists($this->image_path);
        }
        return false;
    }

    // Get file size
    public function getFileSizeAttribute()
    {
        if ($this->image_path && $this->image_exists) {
            $size = Storage::disk('public')->size($this->image_path);
            return $this->formatBytes($size);
        }
        return null;
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}