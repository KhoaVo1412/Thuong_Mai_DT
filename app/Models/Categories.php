<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Categories extends Model
{
    use HasFactory;
    protected $table = 'categories';
    protected $fillable = [
        'id',
        'name',
        'slug',
        'status',
        'description'
    ];
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->slug = Str::slug($model->name);
        });
    }
    public function products()
    {
        return $this->hasMany(Products::class, 'category_id');
    }

    public function brands()
    {
        // Quan hệ thông qua bảng Products
        return $this->hasManyThrough(Brands::class, Products::class, 'category_id', 'id', 'id', 'brand_id');
    }
}
