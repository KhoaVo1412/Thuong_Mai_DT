<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MultipleImgs extends Model
{
    use HasFactory;
    protected $table = 'multiple_imgs';
    protected $fillable = [
        'product_id',
        'image',
        // 'hash',
    ];
}
