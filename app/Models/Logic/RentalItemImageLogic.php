<?php

namespace App\Models\Logic;

use App\Models\RentalItem;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait RentalItemImageLogic
{
    // relationship
    public function rentalItem(): BelongsTo
    {
        return $this->belongsTo(RentalItem::class);
    }
}
