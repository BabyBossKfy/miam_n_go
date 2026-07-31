<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use SoftDeletes;

    protected $table = 'reviews';

    protected $primaryKey = 'id_reviews';

    protected $fillable = [
        'id_customers',
        'id_partners',
        'rating',
        'comment',
        'status',
        'state',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customers', 'id_customers');
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class, 'id_partners', 'id_partners');
    }
}
