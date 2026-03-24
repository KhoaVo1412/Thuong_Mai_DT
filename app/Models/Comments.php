<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    use HasFactory;
    protected $table = 'comments';

    protected $fillable = [
        'id',
        'user_name',
        'user_mail',
        'image',
        'rating',
        'content',
        'product_id',
        'status',
        'created_at',
    ];
    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}
