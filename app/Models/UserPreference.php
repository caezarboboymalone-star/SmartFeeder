<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    protected $table = 'user_preferences';

    protected $primaryKey = 'preference_id';

    protected $fillable = [
        'owner_id',
        'display_mode',
        'feeding_notifications',
        'low_stock_notifications',
        'device_notifications',
    ];

    protected $casts = [
        'feeding_notifications' => 'boolean',
        'low_stock_notifications' => 'boolean',
        'device_notifications' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'owner_id', 'user_id');
    }
}