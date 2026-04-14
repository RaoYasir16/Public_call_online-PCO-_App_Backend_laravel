<?php

namespace App\Transformers\API;

use App\Models\Booking;
use App\Trait\TransformData;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class BookingTransformer extends TransformerAbstract
{
    use TransformData;

    /**
     * @param Booking $booking
     * @return array
     */
    public function transform(Booking $booking): array
    {
        return [
            'id' => (int)$booking->id,
            'booking_id' => $booking->booking_id,
            'date' => $booking->date,
            'status' => $booking->status,
            'time' => $booking->time,
            'description' => $booking->description,
            'attachments_url' => asset(Storage::disk('public')->url("")),
            'attachments' => $booking->attachments,
            'address' => $this->transformModel($booking->address, new UserAddressTransformer())['data'],

            // User Details
            'user_id' => (int)$booking->user_id,
            'user_name'  => optional($booking->user)->name ?? 'N/A',
            'user_image' => optional($booking->user)->profile_picture_url ?? 'N/A',

            // Freelancer Details
            'freelancer_id' => (int)$booking->freelancer_id,
            'freelancer_view_id' => (string)$booking->freelancer->freelancer_id,
            'freelancer_name' => (string)$booking->freelancer->name,
            'freelancer_image' => (string)$booking->freelancer->profile_picture_url,

            // reviews
            'freelancer_review' => (bool)$booking->reviews->where('giver_id', $booking->freelancer_id)->first(),
            'user_review' => (bool)$booking->reviews->where('giver_id', $booking->user_id)->first(),
            'reviews' => $this->transformCollection($booking->reviews, ReviewTransformer::class)['data'],
        ];
    }
}
