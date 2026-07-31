<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeliveryDetail extends Model
{
    use SoftDeletes;

    protected $table = 'delivery_details';

    protected $fillable = [
        'product',
        'status',
        'state',
        'delivery_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function delivery()
    {
        return $this->belongsTo(Delivery::class, 'delivery_id', 'id');
    }
}
