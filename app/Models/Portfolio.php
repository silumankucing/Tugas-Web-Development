<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Portfolio extends Model
{
    use HasFactory, HasSlug;

    public const SORT_OPTIONS = [
        'newest' => 'Terbaru',
        'oldest' => 'Terlama',
        'title_asc' => 'Judul (A-Z)',
        'title_desc' => 'Judul (Z-A)',
    ];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class, 'portfolio_technologies')
            ->withTimestamps();
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term): void {
            $query->where('title', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")
                ->orWhereHas(
                    'technologies',
                    fn (Builder $technology) => $technology->where('name', 'like', "%{$term}%")
                );
        });
    }

    public function scopeSort(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'oldest' => $query->orderBy('published_at')->orderBy('id'),
            'title_asc' => $query->orderBy('title'),
            'title_desc' => $query->orderBy('title', 'desc'),
            default => $query->orderByDesc('published_at')->orderByDesc('id'),
        };
    }
}
