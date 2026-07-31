<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Delivery extends Model
{
    use SoftDeletes;

    protected $table = 'delivery';

    protected $fillable = [
        'reference',
        'area_delivery',
        'status',
        'state',
        'order_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }

    public function deliveryDetails()
    {
        return $this->hasMany(DeliveryDetail::class, 'delivery_id', 'id');
    }
}
