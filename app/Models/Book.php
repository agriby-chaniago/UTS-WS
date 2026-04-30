<?php

namespace App\Models;

use App\Models\Loan;
use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    /** @use HasFactory<BookFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category',
        'description',
        'published_year',
        'stock',
        'borrowed_count',
    ];

    protected $appends = [
        'available_stock',
    ];

    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'stock' => 'integer',
            'borrowed_count' => 'integer',
        ];
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function getAvailableStockAttribute(): int
    {
        return max(0, (int) $this->stock - (int) $this->borrowed_count);
    }
}
