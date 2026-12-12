<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChickenGroup extends Model
{
    protected $table = 'chicken_groups';

    protected $fillable = [
        'initial_population',
        'number_of_chickens',
        'date_added',
        'description',
    ];

    protected $casts = [
        'initial_population' => 'integer',
        'number_of_chickens' => 'integer',
        'date_added' => 'date',
    ];
}
