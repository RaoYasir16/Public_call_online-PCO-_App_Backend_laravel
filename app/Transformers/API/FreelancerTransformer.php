<?php

namespace App\Transformers\API;

use App\Models\User;
use App\Trait\TransformData;
use Carbon\Carbon;
use League\Fractal\TransformerAbstract;

class FreelancerTransformer extends TransformerAbstract
{
    use TransformData;

    /**
     * A Fractal transformer.
     *
     * @param User $model
     * @return array
     */
    public function transform(User $model): array
    {
        return [
            'id' => (int)$model->id,
            'freelancer_id' => (string)$model->freelancer_id,
            'name' => (string)$model->name,
            'phone' => (string)$model->phone,
            'email' => (string)$model->email,
            'image' => (string)$model->profile_picture_url,
            'about' => (string)$model->freelancerDetail?->about,
            'cover_picture' => (string)$model->freelancerDetail?->cover_picture,
            'price' => (string)$model->freelancerDetail?->price,
            'per_side' => (string)$model->freelancerDetail?->per_side,
            'per_hour' => (string)$model->freelancerDetail?->per_hour,
            'category_id' => (string)$model->freelancerDetail?->category?->id,
            'category' => (string)$model->freelancerDetail?->category?->name,
            'country' => (string)$model->country?->name,
            'country_code' => (string)$model->country?->phonecode,
            'city' => (string)$model->city?->name,
            'member_since' => (string)$model->freelancerDetail?->created_at ? Carbon::parse($model->freelancerDetail?->created_at)->format("Y") : "N/A",
            'whatsapp_number' => (string)$model->country?->phonecode . $model->freelancerDetail?->whatsapp_number,
            // Location
            'longitude' => (float)($model->location ? $model->location->longitude : $model->city->longitude),
            'latitude' => (float)($model->location ? $model->location->latitude : $model->city->latitude),
            // Current Stats
            'current_status' => (string)$model->freelancer_current_status ?? 'active',
            // Stats
            'average_rating' => round($model->reviews->avg('rating'), 2),
            'total_jobs' => (int)$model->freelancerBookings->count(),
            // details
            'portfolio' => (array)$this->transformCollection($model->portfolio, FreelancerPortfolioTransformer::class)['data'],
            'reviews' => (array)$this->transformCollection($model->reviews->sortByDesc('id')->take(3), ReviewTransformer::class)['data'],
        ];
    }

}
