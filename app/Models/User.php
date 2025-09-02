<?php

namespace App\Models;

use App\Enums\Booking\StatusEnum;
use App\Enums\User\UserStatus;
use App\Enums\User\UserTypeEnum;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use LogsActivity;
    use Notifiable;
    use SoftDeletes;

    // Storage Directories
    public const PROFILE_PICTURE_STORAGE_DIRECTORY = 'profile-pictures';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'user_type',
        'status',
        'profile_picture',
        'fcm_token',
        'country_id',
        'city_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'freelancer_id',
    ];

    /**
     * Get Profile Picture Url
     */
    public function getProfilePictureUrlAttribute(): string
    {
        if (Storage::disk('public')->exists($this->profile_picture)) {
            return asset(Storage::disk('public')->url($this->profile_picture));
        }

        return asset('assets/admin/img/avatars/no-avatar.png');
    }

    /**
     * A user has one freelancer request.
     */
    public function freelancerRegistrationRequest(): HasOne
    {
        return $this->hasOne(FreelancerRequest::class);
    }

    /**
     * Log Activity
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent('created', fn () => 'User account created')
            ->setDescriptionForEvent('updated', fn () => 'User account updated')
            ->setDescriptionForEvent('deleted', fn () => 'User account deleted')
            ->dontSubmitEmptyLogs()
            ->logUnguarded();
    }

    /**
     * Freelancer Bookings Relation
     */
    public function freelancerBookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'freelancer_id');
    }

    /**
     * Get Freelancer Current Status
     */
    public function getFreelancerCurrentStatusAttribute(): string
    {
        if ( ! $this->country || empty($this->country->timezones)) {
            return 'available';
        }

        $timeZone = $this->country->timezones[0]['zoneName'];
        $currentDate = now()->setTimezone($timeZone)->toDateString();
        $hour = (int) now()->setTimezone($timeZone)->format('H');

        // Determine the current time slot
        $currentSlot = ($hour >= 6 && $hour < 12) ? 'morning'
            : (($hour >= 12 && $hour < 18) ? 'afternoon'
                : (($hour >= 18 && $hour < 24) ? 'evening' : null));

        if ( ! $currentSlot) {
            return 'available'; // No bookings considered for midnight hours
        }

        return $this->freelancerBookings()
            ->where('status', StatusEnum::CONFIRMED) // Adjust status field as per your database structure
            ->where('date', $currentDate) // Ensure the booking is for today
            ->where('time', $currentSlot) // Check if booking matches the time slot
            ->exists() ? 'busy' : 'available';
    }

    /**
     * User Bookings Relation
     */
    public function userBookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'user_id');
    }

    /**
     * Relation with User Location
     */
    public function location(): HasOne
    {
        return $this->hasOne(UserLocation::class);
    }

    /**
     * Relation with Freelancer Detail
     */
    public function freelancerDetail(): HasOne
    {
        return $this->hasOne(FreelancerDetail::class);
    }

    /**
     * Relation with Country
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Relation with City
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Relation with portfolio
     */
    public function portfolio(): HasMany
    {
        return $this->hasMany(FreelancerPortfolio::class, 'freelancer_id');
    }

    /**
     * Relationship with Reviews Gotten
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'taker_id');
    }

    /**
     * Relationship with freelancer profile update request
     */
    public function freelancerProfileUpdateRequest(): HasMany
    {
        return $this->hasMany(FreelancerProfileUpdateRequest::class);
    }

    /**
     * Generate Freelancer Id
     */
    public function getFreelancerIdAttribute(): string
    {
        return 'PCO-F-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
            'user_type' => UserTypeEnum::class,
        ];
    }
}
