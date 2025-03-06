<?php

namespace App\Transformers\API;

use App\Models\UserAddress;
use League\Fractal\TransformerAbstract;

class UserAddressTransformer extends TransformerAbstract
{
    /**
     * @param UserAddress $address
     * @return array
     */
    public function transform(UserAddress $address): array
    {
        return [
            'id' => $address->id,
            'user_id' => (int)$address->user_id,
            'address_type' => $address->address_type,
            'contact_person_name' => $address->contact_person_name,
            'contact_person_number' => $address->contact_person_number,
            'address' => $address->address,
            'road' => $address->road,
            'house' => $address->house,
            'floor' => $address->floor,
            'is_default' => $address->is_default,
            'latitude' => $address->latitude,
            'longitude' => $address->longitude,
        ];
    }
}
