<?php

namespace App\Models;

use Altwaireb\World\Models\Country as Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Country extends Model
{
    use LogsActivity;

    /**
     * Set up the activity logging
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $eventName) => "Country {$eventName}")
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }
}
