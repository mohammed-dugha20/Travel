<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPageSetting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'features' => 'array',
        'stats' => 'array',
    ];
}
