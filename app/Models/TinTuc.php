<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TinTuc extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'name',
        'danh_muc_tin_tuc_id',
        'image',
        'description',
        'detail_descriptions',
        'slug',
        'status',
        'created_at',
    ];
}
