<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Breed extends Model
{
    protected $table = 'breeds';

    protected $primaryKey = 'breed_id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'owner_id',
        'group_name',
        'breed_name',
        'population',
        'age_weeks',
    ];
}
