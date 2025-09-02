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
            ->setDescriptionForEvent('created', fn () => 'Freelancer registration request submitted')
            ->setDescriptionForEvent('updated', fn () => 'Freelancer registration request updated')
            ->setDescriptionForEvent('deleted', fn () => 'Freelancer registration request deleted')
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
