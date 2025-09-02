<?php

namespace App\Models;

use App\Enums\Freelancer\RequestStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class FreelancerProfileUpdateRequest extends Model
{
    use LogsActivity;

    public const PROFILE_PICTURE_STORAGE_DIRECTORY = "freelancer-profile-update-photos";

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'data',
        'status',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
    ];

    /**
     * Log Activity
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent('created', fn () => 'Freelancer profile update request submitted')
            ->setDescriptionForEvent('updated', fn () => 'Freelancer profile update request updated')
            ->setDescriptionForEvent('deleted', fn () => 'Freelancer profile update request deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }

    /**
     * Relation with User
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => RequestStatusEnum::class,
            'data' => "json"
        ];
    }
}
