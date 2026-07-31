<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasSlug;
    use SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'label_products',
        'image',
        'slug',
        'price',
        'is_special',
        'state',
        'partner_id',
        'category_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_special' => 'boolean',
    ];

    public function getImageAttribute($value)
    {
        return $value ? \Storage::disk('public')->url($value) : null;
    }

    public function slugSourceField(): string
    {
        return 'label_products';
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id', 'id');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'product_id', 'id');
    }
}
