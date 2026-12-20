<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, Translatable;

    protected array $translatable = ['name', 'description'];

    protected $fillable = [
        'vendor_id', 'store_category_id', 'name', 'name_en', 'description', 'description_en',
        'price', 'sale_price', 'images', 'stock', 'is_active',
    ];

    protected $casts = [
        'images'     => 'array',
        'price'      => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_active'  => 'boolean',
    ];

    protected static function booted()
    {
        // Products created without a vendor (integration API, older clients) go to the house vendor (the first one).
        static::creating(fn (Product $p) => $p->vendor_id ??= Vendor::orderBy('id')->value('id'));
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category()
    {
        return $this->belongsTo(StoreCategory::class, 'store_category_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        // visible in the app: product enabled and its vendor enabled
        return $query->where('is_active', true)
            ->whereHas('vendor', fn ($q) => $q->where('is_active', true));
    }

    public function getEffectivePriceAttribute(): string
    {
        return $this->sale_price ?? $this->price;
    }

    public function getFirstImageAttribute(): ?string
    {
        return $this->images[0] ?? null;
    }
}
