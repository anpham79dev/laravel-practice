<?php

namespace App\Models;

use App\Models\Logic\RentalItemImageLogic;
use Illuminate\Database\Eloquent\Model;

class RentalItemImage extends Model
{
    use RentalItemImageLogic;

    protected $fillable = [
        'path',
        'is_primary',
        'sort_order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
    ];
}
