<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    // Sab columns allowed hain
    protected $guarded = [];

    // FIXED: Update casts to match your database columns
    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'in_stock' => 'boolean', // This exists in database
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
    ];

    // FIXED: Add 'in_stock' to appends array
    protected $appends = [
        'main_image_url',
        'gallery_count',
        'has_discount',
        'discount_percentage',
        'has_gallery',
        'gallery_images',
        'in_stock', // This was missing - ADD THIS LINE
        'stock_status',
        'stock_status_color',
        'is_on_sale',
        'sale_price_formatted',
        'final_price',
        'formatted_final_price',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id')
                    ->orderBy('is_main', 'desc')
                    ->orderBy('sort_order', 'asc')
                    ->orderBy('created_at', 'asc');
    }

    // HELPER METHODS:
    
    // Get main image URL
    public function getMainImageUrlAttribute()
    {
        // First try to get main image from gallery
        $mainGalleryImage = $this->images()->where('is_main', true)->first();
        if ($mainGalleryImage && $mainGalleryImage->image_path) {
            return $this->getImageUrl($mainGalleryImage->image_path);
        }
        
        // Then try the first gallery image
        $firstGalleryImage = $this->images()->first();
        if ($firstGalleryImage && $firstGalleryImage->image_path) {
            return $this->getImageUrl($firstGalleryImage->image_path);
        }
        
        // Fallback to main image field
        if ($this->image) {
            return $this->getImageUrl($this->image);
        }
        
        // Return placeholder if no image
        return asset('assets/images/placeholder-product.jpg');
    }
    
    // Helper method to get image URL
    private function getImageUrl($path)
    {
        if (strpos($path, 'http') === 0) {
            return $path;
        }
        
        return Storage::url($path);
    }
    
    // Get main image path only
    public function getMainImageAttribute()
    {
        $mainGalleryImage = $this->images()->where('is_main', true)->first();
        if ($mainGalleryImage) {
            return $mainGalleryImage->image_path;
        }
        
        $firstGalleryImage = $this->images()->first();
        if ($firstGalleryImage) {
            return $firstGalleryImage->image_path;
        }
        
        return $this->image;
    }
    
    // Get gallery images count
    public function getGalleryCountAttribute()
    {
        return $this->images()->count();
    }
    
    // Check if product has gallery images
    public function getHasGalleryAttribute()
    {
        return $this->gallery_count > 0;
    }
    
    // Get gallery images for carousel/slider
    public function getGalleryImagesAttribute()
    {
        return $this->images()->get()->map(function ($image) {
            return [
                'id' => $image->id,
                'url' => $this->getImageUrl($image->image_path),
                'alt_text' => $image->alt_text,
                'is_main' => $image->is_main,
                'sort_order' => $image->sort_order,
            ];
        });
    }
    
    // Get only non-main gallery images
    public function getAdditionalImagesAttribute()
    {
        return $this->images()->where('is_main', false)->get();
    }
    
    // Check if product has discount
    public function getHasDiscountAttribute()
    {
        return $this->compare_price > 0 && $this->compare_price > $this->price;
    }
    
    // Calculate discount percentage
    public function getDiscountPercentageAttribute()
    {
        if (!$this->has_discount) {
            return 0;
        }
        
        $discount = $this->compare_price - $this->price;
        return round(($discount / $this->compare_price) * 100);
    }
    
    // Get formatted price
    public function getFormattedPriceAttribute()
    {
        return 'Rs. ' . number_format($this->price, 2);
    }
    
    // Get formatted compare price
    public function getFormattedComparePriceAttribute()
    {
        return $this->compare_price > 0 ? 'Rs. ' . number_format($this->compare_price, 2) : null;
    }
    
    // FIXED: in_stock accessor - just return the database value
    public function getInStockAttribute()
    {
        return (bool) $this->attributes['in_stock'] ?? false;
    }
    
    // Get stock status text
    public function getStockStatusAttribute()
    {
        if (!$this->in_stock) {
            return 'Out of Stock';
        }
        
        if ($this->stock_quantity > 10) {
            return 'In Stock';
        } elseif ($this->stock_quantity > 0) {
            return 'Low Stock (' . $this->stock_quantity . ' left)';
        } else {
            return 'Out of Stock';
        }
    }
    
    // Get color-coded stock status
    public function getStockStatusColorAttribute()
    {
        if (!$this->in_stock) {
            return 'danger';
        }
        
        if ($this->stock_quantity > 10) {
            return 'success';
        } elseif ($this->stock_quantity > 0) {
            return 'warning';
        } else {
            return 'danger';
        }
    }
    
    // Check if product is on sale
    public function getIsOnSaleAttribute()
    {
        return $this->sale_price > 0 && $this->sale_price < $this->price;
    }
    
    // Get formatted sale price
    public function getSalePriceFormattedAttribute()
    {
        return $this->sale_price > 0 ? 'Rs. ' . number_format($this->sale_price, 2) : null;
    }
    
    // Get final price (sale or regular)
    public function getFinalPriceAttribute()
    {
        return $this->sale_price > 0 ? $this->sale_price : $this->price;
    }
    
    // Get formatted final price
    public function getFormattedFinalPriceAttribute()
    {
        return 'Rs. ' . number_format($this->final_price, 2);
    }
    
    // Scope for active products
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    // Scope for featured products
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
    
    // Scope for trending products
    public function scopeTrending($query)
    {
        return $query->where('is_trending', true);
    }
    
    // Scope for in-stock products
    public function scopeInStock($query)
    {
        return $query->where('in_stock', true)->where('stock_quantity', '>', 0);
    }
    
    // Scope for products with gallery
    public function scopeWithGallery($query, $minCount = 1)
    {
        return $query->has('images', '>=', $minCount);
    }
    
    // Scope for discounted products
    public function scopeDiscounted($query)
    {
        return $query->where('compare_price', '>', 0)
                     ->whereColumn('compare_price', '>', 'price');
    }
    
    // Scope for on sale products
    public function scopeOnSale($query)
    {
        return $query->where('sale_price', '>', 0)
                     ->whereColumn('sale_price', '<', 'price');
    }
    
    // Get sale discount percentage
    public function getSaleDiscountPercentageAttribute()
    {
        if ($this->sale_price > 0 && $this->price > $this->sale_price) {
            $discount = $this->price - $this->sale_price;
            return round(($discount / $this->price) * 100);
        }
        return 0;
    }
}