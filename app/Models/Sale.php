<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    protected $fillable = ['product_id', 'user_id', 'quantity', 'quantity_sold', 'sale_price', 'revenue', 'sold_at'];
    protected $appends = ['product_name', 'user_name'];

    protected $casts = [
        'sale_price' => 'decimal:2',
        'revenue' => 'decimal:2',
        'sold_at' => 'datetime',
    ];

    protected $hidden = ['product', 'user'];

    public function getProductNameAttribute()
    {
        return $this->product?->name ?? null;
    }

    public function getUserNameAttribute()
    {
        return $this->user?->name ?? null;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
