<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedStockObservation extends Model
{
    protected $table = 'feed_stock_observations';

    protected $fillable = [
        'feed_inventory_id',
        'observed_quantity_grams',
        'observed_at',
    ];

    protected $casts = [
        'observed_quantity_grams' => 'decimal:2',
        'observed_at' => 'datetime',
    ];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(
            FeedInventory::class,
            'feed_inventory_id'
        );
    }
}
