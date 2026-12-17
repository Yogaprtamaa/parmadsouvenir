<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    /**
     * Daftar kategori beserta ikon Bootstrap Icons-nya.
     */
    public const CATEGORIES = [
        'Pakaian' => 'bi-bag',
        'Aksesoris' => 'bi-watch',
        'Alat Tulis' => 'bi-pencil',
        'Drinkware' => 'bi-cup-hot',
    ];

    /**
     * Batas stok yang dianggap menipis.
     */
    public const LOW_STOCK = 5;

    /**
     * Kolom yang diizinkan untuk mass assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'category',
        'price',
        'stock',
        'description',
        'is_featured',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Inisial nama produk (dipakai pada thumbnail), misalnya "Jaket Almamater" => "JA".
     */
    protected function initials(): Attribute
    {
        return Attribute::get(
            fn () => Str::upper(
                collect(explode(' ', $this->name))
                    ->take(2)
                    ->map(fn ($word) => Str::substr($word, 0, 1))
                    ->implode('')
            )
        );
    }

    public function isLowStock(): bool
    {
        return $this->stock > 0 && $this->stock <= self::LOW_STOCK;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }
}
