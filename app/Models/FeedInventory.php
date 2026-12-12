<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedInventory extends Model
{
    protected $table = 'feed_inventory';

    protected $fillable = [
        'feed_name',
        'quantity',
        'unit',
        'minimum_stock',
        'assumed_daily_consumption_kg',
        'last_restock_date',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'minimum_stock' => 'decimal:2',
        'assumed_daily_consumption_kg' => 'decimal:3',
        'last_restock_date' => 'date',
    ];

    public function refills(): HasMany
    {
        return $this->hasMany(FeedRefill::class, 'feed_inventory_id');
    }
}
