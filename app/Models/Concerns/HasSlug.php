<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = $model->generateUniqueSlug();
            }
        });

        static::updating(function ($model) {
            $sourceField = $model->slugSourceField();

            if (empty($model->slug) || $model->isDirty($sourceField)) {
                $model->slug = $model->generateUniqueSlug();
            }
        });
    }

    public static function findByIdOrSlugOrFail(string $idOrSlug): static
    {
        $key = (new static())->getKeyName();

        return ctype_digit($idOrSlug)
            ? static::where($key, $idOrSlug)->firstOrFail()
            : static::where('slug', $idOrSlug)->firstOrFail();
    }

    public function generateUniqueSlug(): string
    {
        $base = Str::slug($this->{$this->slugSourceField()});
        $slug = $base;
        $suffix = 2;

        $query = static::withTrashed()->where('slug', $slug);
        if ($this->exists) {
            $query->where($this->getKeyName(), '!=', $this->getKey());
        }

        while ($query->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;

            $query = static::withTrashed()->where('slug', $slug);
            if ($this->exists) {
                $query->where($this->getKeyName(), '!=', $this->getKey());
            }
        }

        return $slug;
    }

    abstract public function slugSourceField(): string;
}
