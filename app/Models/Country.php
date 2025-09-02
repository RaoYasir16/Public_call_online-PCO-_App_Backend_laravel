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
            ->setDescriptionForEvent('created', fn () => 'Country created')
            ->setDescriptionForEvent('updated', fn () => 'Country updated')
            ->setDescriptionForEvent('deleted', fn () => 'Country deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }
}
