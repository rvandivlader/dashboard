<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

    // Relasi
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function images(): HasMany { return $this->hasMany(ProductImage::class); }
    public function stockMovements(): HasMany { return $this->hasMany(StockMovement::class); }

    // Accessor untuk Stock Alert
    public function isLowStock(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->stock > 0 && $this->stock < $this->min_stock,
        );
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Fungsi utama untuk menyesuaikan stok dan mencatat pergerakannya.
     */
    public function adjustStock(int $quantity, string $type, ?string $note = null): void
    {
        if ($type === 'in') {
            $this->increment('stock', $quantity);
        } elseif ($type === 'out') {
            $this->decrement('stock', $quantity);
        }

        $this->stockMovements()->create([
            'quantity' => $quantity,
            'change_type' => $type,
            'note' => $note,
            'created_by' => auth()->id(),
        ]);
    }
}
