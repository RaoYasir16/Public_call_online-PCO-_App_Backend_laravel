<?php

namespace App\Http\Controllers\API;

use App\Enums\User\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\User\DisableRequest;
use App\Http\Requests\API\User\FcmTokenRequest;
use App\Http\Requests\API\User\UpdatePasswordRequest;
use App\Http\Requests\API\User\UpdateRequest;
use App\Services\FreelancerProfileUpdateRequestService;
use App\Services\UserService;
use App\Trait\TransformData;
use App\Transformers\API\UserTransformer;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use TransformData;

    /**
     * @var UserService $service
     */
    private UserService $service;

    /**
     * @var FreelancerProfileUpdateRequestService $freelancerProfileUpdateRequestService
     */
    private FreelancerProfileUpdateRequestService $freelancerProfileUpdateRequestService;

    /**
     * @param UserService $service
     * @param FreelancerProfileUpdateRequestService $freelancerProfileUpdateRequestService
     */
    public function __construct(UserService $service, FreelancerProfileUpdateRequestService $freelancerProfileUpdateRequestService)
    {
        $this->service = $service;
        $this->freelancerProfileUpdateRequestService = $freelancerProfileUpdateRequestService;
    }

    /**
     * User
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $relations = ['country', 'city', 'location'];
        if (UserTypeEnum::CUSTOMER === $user->user_type) {
            $relations[] = 'freelancerRegistrationRequest';
        } else {
            $relations[] = 'freelancerDetail';
            $relations[] = 'freelancerProfileUpdateRequest';
        }
        $user->load($relations);
        return $this->returnJsonResponse(
            data: $this->transformModel($user, new UserTransformer())['data']
        );
    }

    /**
     * Update User Profile
     *
     * @param UpdateRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function update(UpdateRequest $request): JsonResponse
    {
        if (UserTypeEnum::FREELANCER === Auth::user()->user_type) {
            $this->freelancerProfileUpdateRequestService->updateOrCreateProfileUpdateRequest(Auth::user(), $request->validated());

            return $this->returnJsonResponse("Request Submitted, We will review and notify you.");
        }
        $this->service->updateUser($request->validated(), Auth::id());

        return $this->returnJsonResponse("Profile Updated Successfully");
    }

    /**
     * Update Password
     *
     * @param UpdatePasswordRequest $request
     * @return JsonResponse
     */
    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        $this->service->update(Auth::id(), ['password' => Hash::make($request->validated()['new_password'])]);

        return $this->returnJsonResponse("Password Updated Successfully");
    }

    /**
     * Temporary Disabled
     *
     * @param DisableRequest $request
     * @return JsonResponse
     */
    public function temporaryDisabled(DisableRequest $request): JsonResponse
    {
        $user = $request->user();
        if ($user && UserTypeEnum::FREELANCER === $user?->user_type) {
            $user->temporary_disabled = (bool)$request->validated()['temporary_disabled'];
            $user->save();
        }
        return $this->returnJsonResponse();
    }

    /**
     * Update FCM Token
     *
     * @param FcmTokenRequest $request
     * @return JsonResponse
     */
    public function updateFcmToken(FcmTokenRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->fcm_token = $request->validated()['fcm_token'];
        $user->save();
        return $this->returnJsonResponse();
    }
}
