<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;
    protected $table = 'orders';
    protected $fillable = [
        'id',
        'custommer_id',
        'total_amount',
        'shipping_address',
        'payment_method',
        'note',
        'status',
    ];
    public function customer()
    {
        return $this->belongsTo(Custommers::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetails::class);
    }
}
