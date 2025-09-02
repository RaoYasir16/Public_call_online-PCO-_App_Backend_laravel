<?php

namespace App\Models;

use App\Enums\SystemSettingEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SystemSetting extends Model
{
    use LogsActivity;

    // Storage Directory
    public const STORAGE_DIRECTORY = 'system-settings';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Log Activity
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent('created', fn () => 'System setting created')
            ->setDescriptionForEvent('updated', fn () => 'System setting updated')
            ->setDescriptionForEvent('deleted', fn () => 'System setting deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }


    // TODO::Remove this function
    /**
     * Get Profile Picture Url
     *
     * @return string
     */
    public function getCompanyLogoUrlAttribute(): string
    {
        if (Storage::disk('public')->exists($this->value)) {
            return asset(Storage::disk('public')->url($this->value));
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
            'key' => SystemSettingEnum::class
        ];
    }
}
