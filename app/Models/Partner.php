<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Partner extends Model
{
    use HasSlug;
    use SoftDeletes;

    protected $table = 'partners';

    protected $fillable = [
        'label_partners',
        'image',
        'slug',
        'state',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function getImageAttribute($value)
    {
        return $value ? \Storage::disk('public')->url($value) : null;
    }

    public function slugSourceField(): string
    {
        return 'label_partners';
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'partner_users',
            'partner_id',
            'user_id'
        );
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'partner_id', 'id');
    }
}
