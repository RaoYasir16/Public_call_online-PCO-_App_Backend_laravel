<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Review extends Model
{
    use LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'giver_id',
        'taker_id',
        'rating',
        'comment',
    ];

    /**
     * Define relationship with Giver User.
     *
     * @return BelongsTo
     */
    public function giver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'giver_id');
    }

    /**
     * Define relationship with Taker User.
     *
     * @return BelongsTo
     */
    public function taker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'taker_id');
    }

    /**
     * Define relationship with Booking.
     *
     * @return BelongsTo
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }


    /**
     * Set up the activity logging
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent('created', fn () => 'Review submitted')
            ->setDescriptionForEvent('updated', fn () => 'Review updated')
            ->setDescriptionForEvent('deleted', fn () => 'Review deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }
}
