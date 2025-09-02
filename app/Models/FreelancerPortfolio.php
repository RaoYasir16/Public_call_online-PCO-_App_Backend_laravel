<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class FreelancerPortfolio extends Model
{
    use LogsActivity;

    public const STORAGE_DIRECTORY = 'freelancer_portfolios';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'freelancer_id',
        'image',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'image_url',
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get Profile Picture Url
     *
     * @return string
     */
    public function getImageUrlAttribute(): string
    {
        if (Storage::disk('public')->exists($this->image)) {
            return asset(Storage::disk('public')->url($this->image));
        }
        return asset('assets/admin/img/avatars/no-avatar.png');
    }

    /**
     * Log Activity
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent('created', fn () => 'Freelancer portfolio item created')
            ->setDescriptionForEvent('updated', fn () => 'Freelancer portfolio item updated')
            ->setDescriptionForEvent('deleted', fn () => 'Freelancer portfolio item deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }
}
