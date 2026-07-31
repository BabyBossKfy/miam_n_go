<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $table = 'payment';

    protected $fillable = [
        'reference',
        'transaction',
        'type',
        'phone_payment',
        'token',
        'response',
        'status_transaction',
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
}
