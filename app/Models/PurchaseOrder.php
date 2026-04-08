<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'supplier_name',
        'quantity',
        'status',
        'ordered_by',
        'notes',
        'ordered_at',
        'received_at',
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
        'received_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function orderedBy()
    {
        return $this->belongsTo(User::class, 'ordered_by');
    }

    public function markAsReceived(): self
    {
        if ($this->status !== 'received') {
            $this->status = 'received';
            $this->received_at = now();
            $this->save();

            $product = $this->product;
            if ($product) {
                $product->increment('stock', $this->quantity);
            }
        }

        return $this;
    }
}
