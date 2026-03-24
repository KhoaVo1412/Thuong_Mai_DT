<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brands extends Model
{
    use HasFactory;
    protected $table = 'brands';

    protected $fillable = [
        'id',
        'name',
        'category_id',
        'image',
        'description',
        'slug',
        'status',
        'title',
    ];
    public function products()
    {
        return $this->hasMany(Products::class, 'brand_id');
    }
    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }
}
