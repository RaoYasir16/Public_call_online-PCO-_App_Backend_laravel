<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class UserAddress extends Model
{
    use LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'address_type',
        'contact_person_name',
        'contact_person_number',
        'address',
        'road',
        'house',
        'floor',
        'is_default',
        'latitude',
        'longitude',
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log Activity
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent('created', fn () => 'User address created')
            ->setDescriptionForEvent('updated', fn () => 'User address updated')
            ->setDescriptionForEvent('deleted', fn () => 'User address deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }
}
