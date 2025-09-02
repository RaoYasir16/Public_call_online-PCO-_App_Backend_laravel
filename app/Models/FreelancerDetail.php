<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class FreelancerDetail extends Model
{
    use LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'about',
        'whatsapp_number'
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

    /**
     * Log Activity
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent('created', fn () => 'Freelancer profile details created')
            ->setDescriptionForEvent('updated', fn () => 'Freelancer profile details updated')
            ->setDescriptionForEvent('deleted', fn () => 'Freelancer profile details deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }
}
