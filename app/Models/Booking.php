<?php

namespace App\Models;

use App\Enums\Booking\StatusEnum;
use App\Enums\Booking\TimeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Booking extends Model
{
    use LogsActivity;

    public const STORAGE_DIRECTORY = 'bookings';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'freelancer_id',
        'address_id',
        'date',
        'time',
        'status',
        'description',
        'attachments',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'booking_id',
    ];

    /**
     * The attributes that should be cast to specific types or enums.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => StatusEnum::class,
        'time' => TimeEnum::class,
        'attachments' => 'array',
    ];

    /**
     * Generate Booking Id
     *
     * @return string
     */
    public function getBookingIdAttribute(): string
    {
        return "PCO-B-" . str_pad((string)$this->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Define relationship with User as the customer.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Define relationship with User as the freelancer.
     *
     * @return BelongsTo
     */
    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    /**
     * Booking Reviews
     *
     * @return HasMany
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'booking_id');
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'address_id');
    }

    /**
     * Set up the activity logging
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent('created', fn () => 'New booking created')
            ->setDescriptionForEvent('updated', fn () => 'Booking details updated')
            ->setDescriptionForEvent('deleted', fn () => 'Booking cancelled/deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }
}
