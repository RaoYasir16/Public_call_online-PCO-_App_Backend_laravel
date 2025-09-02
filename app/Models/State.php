<?php

namespace App\Models;

use Altwaireb\World\Models\State as Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class State extends Model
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
            ->setDescriptionForEvent('created', fn () => 'State created')
            ->setDescriptionForEvent('updated', fn () => 'State updated')
            ->setDescriptionForEvent('deleted', fn () => 'State deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }
}
