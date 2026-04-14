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
            ->setDescriptionForEvent(fn(string $eventName) => "Freelancer category {$eventName}")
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
        $baseUrl = request()->getSchemeAndHttpHost(); // http://localhost OR https://publiccallonline.com
    
        if (Storage::disk('public')->exists($this->icon)) {
            return $baseUrl . Storage::url($this->icon);
        }
    
        return $baseUrl . '/assets/admin/img/no-category-icon.png';
    }
    
    public function freelancers()
    {
        return $this->hasMany(FreelancerDetail::class, 'category_id');
    }
}
