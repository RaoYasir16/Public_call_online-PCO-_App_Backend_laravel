<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class FreelancerDetail extends Model
{
    use LogsActivity;
    public const STORAGE_DIRECTORY = 'freelancer_coverpicture';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'about',
        'whatsapp_number',
        'promoted',
        'promoted_date',
        'price',
        'cover_picture',
        'per_side',
        'per_hour',
    ];

    /**
     * Relation with Category
     *
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(FreelancerCategory::class, 'category_id', 'id');
    }

   
    public function getCoverPictureAttribute($value)
    {
        if ($value && Storage::disk('public')->exists($value)) {
            return asset(Storage::url($value));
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
            ->setDescriptionForEvent(fn(string $eventName) => "Freelancer profile details {$eventName}")
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected static function booted()
    {
        static::saving(function ($freelancer) {
            if ($freelancer->promoted && !$freelancer->promoted_date) {
                $freelancer->promoted_date = now();
            }
        });
    }
}
