<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedRefill extends Model
{
    protected $fillable = [
        'feed_inventory_id',
        'quantity_added',
        'unit',
        'previous_quantity',
        'new_quantity',
        'notes',
    ];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(FeedInventory::class, 'feed_inventory_id');
    }
}
