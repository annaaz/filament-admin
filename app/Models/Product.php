<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];
    
    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['image_url'];
    
    /**
     * Get the URL for the product image.
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        
        // For local development, use the full URL
        if (app()->environment('local')) {
            return url('storage/' . ltrim($this->image, '/'));
        }
        
        // For production, use the asset helper with the storage path
        return asset('storage/' . ltrim($this->image, '/'));
    }
}
