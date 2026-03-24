<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttributes extends Model
{
    use HasFactory;
    protected $table = 'product_attributes';
    protected $fillable = [
        'id',
        'product_id',
        'attribute_name',
        'attribute_value',
    ];
    public function products()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}
