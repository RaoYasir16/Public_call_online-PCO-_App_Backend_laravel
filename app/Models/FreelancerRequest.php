<?php

namespace App\Models;

use App\Enums\Freelancer\RequestStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class FreelancerRequest extends Model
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
        'data',
        'status',
        'notes'
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'category'
    ];

    /**
     * Log Activity
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $eventName) => "Freelancer registration request {$eventName}")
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
     * Accessor to fetch the related FreelancerCategory.
     *
     * @return FreelancerCategory|null
     */
    public function getCategoryAttribute(): ?FreelancerCategory
    {
        $categoryId = $this->data['category_id'] ?? null;
        return $categoryId ? FreelancerCategory::find($categoryId) : null;
    }

    public function getImageUrlAttribute(): string
    {
        if (Storage::disk('public')->exists($this->cover_picture)) {
            return asset(Storage::disk('public')->url($this->cover_picture));
        }
        return asset('assets/admin/img/avatars/no-avatar.png');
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
