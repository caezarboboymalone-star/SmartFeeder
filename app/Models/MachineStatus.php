<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineStatus extends Model
{
    protected $table = 'machine_statuses';

    protected $fillable = [
        'device_name',
        'device_status',
        'last_seen',
        'ip_address',
        'remarks',
    ];

    protected $casts = [
        'last_seen' => 'datetime',
    ];
}