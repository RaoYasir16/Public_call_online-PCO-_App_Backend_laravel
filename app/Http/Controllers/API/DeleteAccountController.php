<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\DeleteAccountRequest;
use App\Services\DeleteAccountService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class DeleteAccountController extends Controller
{
    /**
     * Constructor
     *
     * @var DeleteAccountService $deleteAccountService
     */
    public function __construct(private DeleteAccountService $deleteAccountService)
    {
    }

    public function deleteAccount(DeleteAccountRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $canDelete = $this->deleteAccountService->canDeleteUser($user);

            if ( ! $canDelete['can_delete']) {
                return $this->returnJsonResponse(message: $canDelete['reason'], status: 422);
            }

            $this->deleteAccountService->deleteUserAccount($user);


            return $this->returnJsonResponse(message: 'Account deleted successfully');
        } catch (Exception $e) {
            return $this->returnJsonResponse(message: 'Failed to delete account', status: 500);
        }
    }
}
