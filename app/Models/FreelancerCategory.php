<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class FreelancerCategory extends Model
{
    use LogsActivity;

    // Storage Directory
    public const ICON_STORAGE_DIRECTORY = 'freelancer-categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'icon',
        'name',
    ];

    /**
     * Log Activity
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent('created', fn () => 'Freelancer category created')
            ->setDescriptionForEvent('updated', fn () => 'Freelancer category updated')
            ->setDescriptionForEvent('deleted', fn () => 'Freelancer category deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }

    /**
     * Get Icon Url
     *
     * @return string
     */
    public function getIconUrlAttribute(): string
    {
        if (Storage::disk('public')->exists($this->icon)) {
            return asset(Storage::disk('public')->url($this->icon));
        }
        return asset('assets/admin/img/no-category-icon.png');
    }
}
