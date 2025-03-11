<?php

namespace App\Transformers\API;

use App\Models\Notification;
use League\Fractal\TransformerAbstract;

class NotificationTransformer extends TransformerAbstract
{
    /**
     * @param Notification $notification
     * @return array
     */
    public function transform(Notification $notification): array
    {
        return [
            'id' => (int)$notification->id,
            'user_id' => (int)$notification->user_id,
            'title' => (string)$notification->title,
            'description' => (string)$notification->description,
            'status' => (int)$notification->status,
            'created_at' => (string)$notification->created_at->diffForHumans(),
        ];
    }
}
