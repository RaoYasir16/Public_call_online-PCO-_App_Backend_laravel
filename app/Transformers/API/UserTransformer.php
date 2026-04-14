<?php

namespace App\Transformers\API;

use App\Enums\Freelancer\RequestStatusEnum;
use Illuminate\Database\Eloquent\Model;
use League\Fractal\TransformerAbstract;

class UserTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Model $model
     * @return array
     */
    public function transform(Model $model): array
    {
        // Basic User Details
        $data = $this->getBasicDetails($model);

        // Add Relations
        $this->addFreelancerRegistrationRequest($model, $data);
        $this->addLocation($model, $data);
        $this->addFreelancerDetails($model, $data);
        $this->addCountryAndCityDetails($model, $data);

        return $data;
    }

    /**
     * Get basic details of the user.
     *
     * @param Model $model
     * @return array
     */
    private function getBasicDetails(Model $model): array
    {
        return [
            'id' => (int)$model->id,
            'name' => (string)$model->name,
            'phone' => (string)$model->phone,
            'email' => (string)$model->email,
            'user_type' => (string)$model->user_type->value,
            'image' => (string)$model->profile_picture_url,
            'fcm_token' => (string)$model->fcm_token,
            'freelancer_request_status' => "no-request",
            'freelancer_request_note' => "",
            'about' => "",
            'category_id' => (int)-1 ,
            'temporary_disabled' => false,
            'freelancer_profile_update_request' => ""
        ];
    }

    /**
     * Add freelancer registration request data to the user details.
     *
     * @param Model $model
     * @param array &$data
     * @return void
     */
    private function addFreelancerRegistrationRequest(Model $model, array &$data): void
    {
        if ($model->relationLoaded('freelancerRegistrationRequest')) {
            $freelancerRequest = $model->freelancerRegistrationRequest;
            if ($freelancerRequest) {
                $data['about'] = $freelancerRequest->data['about'] ?? $data['about'];
                $data['category_id'] = (int)$freelancerRequest->data['category_id'] ?? $data['category_id'];
                $data['freelancer_request_status'] = $freelancerRequest->status->value ?? $data['freelancer_request_status'];
                $data['freelancer_request_note'] = $freelancerRequest->notes;
            }
        }
    }

    /**
     * Add location data to the user details.
     *
     * @param Model $model
     * @param array &$data
     * @return void
     */
    private function addLocation(Model $model, array &$data): void
    {
        if ($model->relationLoaded('location')) {
            $location = $model->location;
            if ($location) {
                $longitude = $location->longitude ?? 0.00;
                $latitude = $location->latitude ?? 0.00;
            } else {
                $longitude = $model->city->longitude ?? 0.00;
                $latitude = $model->city->latitude ?? 0.00;
            }
            $data['latitude'] = (float)$latitude;
            $data['longitude'] = (float)$longitude;
        }
    }

    /**
     * Add freelancer details to the user details.
     *
     * @param Model $model
     * @param array &$data
     * @return void
     */
    private function addFreelancerDetails(Model $model, array &$data): void
    {
        if ($model->relationLoaded('freelancerDetail')) {
            $freelancerDetail = $model->freelancerDetail;
            if ($freelancerDetail) {
                $data['about'] = $freelancerDetail->about ?? $data['about'];
                $data['category_id'] = (int)$freelancerDetail->category_id ?? $data['category_id'];
                $data['whatsapp_number'] = $freelancerDetail->whatsapp_number ?? "";
                $data['freelancer_request_status'] = RequestStatusEnum::APPROVED->value;
                $data['temporary_disabled'] = (bool)$model->temporary_disabled;
            }
        }

        if ($model->relationLoaded('freelancerProfileUpdateRequest')) {
            $latestRequest = $model->freelancerProfileUpdateRequest()->latest()->first();
            if ($latestRequest) {
                $data['freelancer_profile_update_request'] = $latestRequest->status;
            }
        }
    }

    private function addCountryAndCityDetails(Model $model, array &$data): void
    {
        if ($model->relationLoaded('country') && $model->relationLoaded('city')) {
            $countryDetails = $model->country;
            $cityDetails = $model->city;
            $data['country_id'] = $countryDetails->id ?? -1;
            $data['country_name'] = $countryDetails?->name;
            $data['country_emoji'] = $countryDetails?->emoji;
            $data['phone_code'] = $countryDetails?->phonecode;
            $data['city_id'] = $cityDetails->id ?? -1;
            $data['city_name'] = $cityDetails?->name;
        }
    }
}
