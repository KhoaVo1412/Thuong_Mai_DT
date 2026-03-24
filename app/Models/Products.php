<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;
    protected $table = 'products';
    protected $fillable = [
        'id',
        'name',
        'category_id',
        'brand_id',
        'description',
        'desc',
        'image_main',
        'price',
        'price_percent',
        'price_sale',
        'price_amount',
        'quantity',
        'model',
        'slug',
        'video',
        'status',
    ];
    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function brands()
    {
        return $this->belongsTo(Brands::class, 'brand_id');
    }
    public function attributes()
    {
        return $this->hasMany(ProductAttributes::class, 'product_id');
    }
    public function comments()
    {
        return $this->hasMany(Comments::class, 'product_id');
    }
    public function images()
    {
        return $this->hasMany(MultipleImgs::class, 'product_id');
    }
}
