<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Banner extends Model
{
    use HasFactory;

    // Storage Directory
    public const BANNER_IMAGE_STORE = 'banner-image';

    protected $table = 'banners';

    protected $fillable = [
        'image',
        'url',
        'is_internal',
        'status'
    ];

    const ACTIVE = 1;
    const INACTIVE = 0;

    /**
     * Accessor: Return full image URL
     */
    public function getImageAttribute($value)
    {
        if (!$value) {
            return null;
        }

        // Convert stored path (like "banner-image/file.jpg") into accessible URL
        return asset('storage/' . $value);
    }

    /**
     * Helper: Get the raw stored path (used for deletion)
     */
    public function getRawImagePath()
    {
        return $this->getAttributes()['image'] ?? null;
    }
}
