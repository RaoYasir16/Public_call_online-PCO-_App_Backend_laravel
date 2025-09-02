<?php

namespace App\Models;

use Altwaireb\World\Models\City as Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class City extends Model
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
            ->setDescriptionForEvent('created', fn () => 'City created')
            ->setDescriptionForEvent('updated', fn () => 'City updated')
            ->setDescriptionForEvent('deleted', fn () => 'City deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }
}
