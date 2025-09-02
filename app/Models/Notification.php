<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Notification extends Model
{
    use LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'time_ago',
        'formatted_created_at',
        'display_time',
        'exact_time',
        'relative_time',
    ];

    /**
     * Relationship with User
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for admin notifications (where user_id is null)
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForAdmins($query)
    {
        return $query->whereNull('user_id');
    }

    /**
     * Scope for user notifications (where user_id is not null)
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for unread notifications
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUnread($query)
    {
        return $query->where('status', 0);
    }

    /**
     * Scope for read notifications
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     */
    public function scopeRead($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Mark notification as read
     *
     * @return bool
     */
    public function markAsRead(): bool
    {
        return $this->update(['status' => 1]);
    }

    /**
     * Mark notification as unread
     *
     * @return bool
     */
    public function markAsUnread(): bool
    {
        return $this->update(['status' => 0]);
    }

    /**
     * Get time ago attribute
     *
     * @return string
     */
    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get formatted created at attribute
     *
     * @return string
     */
    public function getFormattedCreatedAtAttribute(): string
    {
        return $this->created_at->format('M d, Y \a\t H:i');
    }

    /**
     * Get display time attribute (for notifications)
     *
     * @return string
     */
    public function getDisplayTimeAttribute(): string
    {
        return $this->created_at->format('M d, Y \a\t H:i');
    }

    /**
     * Get exact time attribute (for tooltips)
     *
     * @return string
     */
    public function getExactTimeAttribute(): string
    {
        return $this->created_at->format('F d, Y \a\t g:i A');
    }

    /**
     * Get relative time attribute (e.g., "5 minutes ago")
     *
     * @return string
     */
    public function getRelativeTimeAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }


    /**
     * Set up the activity logging
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent('created', fn () => 'Notification sent')
            ->setDescriptionForEvent('updated', fn () => 'Notification updated')
            ->setDescriptionForEvent('deleted', fn () => 'Notification deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }
}
