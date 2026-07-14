<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Dish extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'category_id',
        'is_active',
        'photo',
    ];

    protected $casts = [
        'price' => 'float',
        'is_active' => 'boolean',
    ];

    // ============================================================
    // RELATIONS
    // ============================================================

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // ============================================================
    // SCOPES (filtres)
    // ============================================================

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where('name', 'like', "%{$search}%");
    }

    // ============================================================
    // ACCESSEURS
    // ============================================================

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2, ',', ' ') . ' €';
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return $this->photo;
        }

        $defaultImages = [
            'Pizza' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=200',
            'Burger' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=200',
            'Salade' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=200',
            'Pâtes' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=200',
            'Poisson' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=200',
            'Viande' => 'https://images.unsplash.com/photo-1546964124-0cce460f38ef?w=200',
            'Poulet' => 'https://images.unsplash.com/photo-1562967914-608f82629710?w=200',
            'Soupe' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=200',
            'Sushi' => 'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?w=200',
            'Tacos' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=200',
            'Dessert' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=200',
            'Boisson' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=200',
            'Glace' => 'https://images.unsplash.com/photo-1505394033641-40c6ad1178d7?w=200',
        ];

        foreach ($defaultImages as $keyword => $url) {
            if (stripos($this->name, $keyword) !== false) {
                return $url;
            }
        }

        return 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200';
    }
}