<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Custommers extends Model
{
    use HasFactory;
    protected $table = 'custommers';
    protected $fillable = [
        'id',
        'name',
        'image',
        'email',
        'password',
        'phone',
        'address',
        'city',
        'status',
        'is_registered',
    ];
    public function orders()
    {
        return $this->hasMany(Orders::class);
    }
}
