<?php

namespace App\Transformers\API;

use App\Models\Chat;
use League\Fractal\TransformerAbstract;

class ChatTransformer extends TransformerAbstract
{
    /**
     * @param Chat $chat
     * @return array
     */
    public function transform(Chat $chat): array
    {
        $user = $this->chatUser($chat->userOne, $chat->userTwo);
        return [
            'id' => (int)$chat->id,
            'user_id' => $user->id,
            'user_image' => $user->profile_picture_url,
            'user_name' => $user->name,
            'last_message' => optional($chat->messages()->latest()->first())->message,
            'created_at' => $chat->created_at->toDateTimeString(),
            'updated_at' => $chat->updated_at->toDateTimeString(),
        ];
    }

    /**
     * Check user an return the other
     *
     * @param $userOne
     * @param $userTwo
     * @return mixed
     */
    public function chatUser($userOne, $userTwo): mixed
    {
        return $userOne->id === auth()->user()->id ? $userTwo : $userOne;
    }
}
