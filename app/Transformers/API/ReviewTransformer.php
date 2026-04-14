<?php

namespace App\Transformers\API;

use App\Models\Review;
use League\Fractal\TransformerAbstract;

class ReviewTransformer extends TransformerAbstract
{
    /**
     * @param Review $review
     * @return array
     */
    public function transform(Review $review): array
    {
        return [
            'id' => (int)$review->id,
            'rating' => (int)$review->rating,
            'comment' => (string)$review->comment,
            'booking_id' => (int)$review->booking_id,
            'giver_id' => (int)$review->giver_id,
            'giver_name' => (string)$review->giver?->name ?? "N/A",
            'giver_image' => $review->giver?->profile_picture_url, 
            'taker_id' => (int)$review->taker_id,
            'taker_name' => (string)$review->taker?->name ?? "N/A",
            'taker_image' => (string)$review->taker->profile_picture_url,
            'created_at' => (string)$review->created_at->diffForHumans(),
        ];
    }
}
