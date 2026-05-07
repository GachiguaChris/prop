<?php

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['name', 'price_cents', 'max_units', 'features'];

    protected $casts = ['features' => 'array'];
}
