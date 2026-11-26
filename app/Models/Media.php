<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    public const CATEGORIES = ['Anime', 'Drama', 'Manga', 'Light Novel'];

    protected $table = 'media';

    protected $fillable = [
        'title',
        'genre',
        'year',
        'category',
        'rating',
        'total',
        'creator',
    ];

    protected $casts = [
        'year'   => 'integer',
        'rating' => 'float',
        'total'  => 'integer',
    ];


    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }


    protected function unit(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => match ($attributes['category'] ?? null) {
                'Manga'       => 'chapter',
                'Light Novel' => 'volume',
                default       => 'episode',
            },
        );
    }


    protected function detail(): Attribute
    {
        return Attribute::make(
            get: function ($value, array $attributes) {
                $title    = $attributes['title'];
                $category = $attributes['category'];
                $total    = $attributes['total'];
                $creator  = $attributes['creator'];

                if (in_array($category, ['Anime', 'Drama'], true)) {
                    return "{$title} ({$category}) produksi {$creator} dengan {$total} episode. Siap ditonton.";
                }

                return "{$title} ({$category}) karya {$creator} memiliki {$total} {$this->unit}. Siap dibaca.";
            },
        );
    }


    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn (Builder $q) => $q->where('title', 'like', "%{$keyword}%"));
    }


    public function scopeOfCategory(Builder $query, ?string $category): Builder
    {
        return $query->when($category, fn (Builder $q) => $q->where('category', $category));
    }
}
