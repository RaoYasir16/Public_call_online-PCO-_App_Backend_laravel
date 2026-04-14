<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\FreelancerDataTable;
use App\Enums\User\UserStatus;
use App\Enums\User\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FreelancerRequest;
use App\Models\User;
use App\Services\CityService;
use App\Services\CountryService;
use App\Services\DeleteAccountService;
use App\Services\UserService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FreelancerController extends Controller
{
    private UserService $service;
    private CountryService $countryService;
    private CityService $cityService;
    private DeleteAccountService $deleteAccountService;

    /**
     * Constructor
     */
    public function __construct(UserService $service, CountryService $countryService, CityService $cityService, DeleteAccountService $deleteAccountService)
    {
        $this->service = $service;
        $this->countryService = $countryService;
        $this->cityService = $cityService;
        $this->deleteAccountService = $deleteAccountService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(FreelancerDataTable $dataTable)
    {
        return $dataTable->render('admin.freelancers.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return JsonResponse|void
     */
    public function create()
    {
        if (request()->ajax()) {
            $countries = $this->countryService->all()->pluck('name', 'id');
            $cities = collect();

            return $this->returnJsonResponse(data: ['data' => [
                'html' => view('admin.freelancers.form')
                    ->with('title', 'Create New')
                    ->with('actionRoute', route('admin.freelancers.store'))
                    ->with('actionMethod', 'POST')
                    ->with('countries', $countries)
                    ->with('cities', $cities)
                    ->render(),
            ]]);
        }
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse|void
     */
    public function store(FreelancerRequest $request)
    {
        if (request()->ajax()) {
            $validatedData = $request->validated();
            $validatedData['password'] = Hash::make($validatedData['password']);
            $validatedData['user_type'] = UserTypeEnum::FREELANCER;
            $validatedData['status'] = UserStatus::ACTIVE;
            $validatedData['profile_picture'] = Storage::disk('public')->put(User::PROFILE_PICTURE_STORAGE_DIRECTORY, $validatedData['profile_picture']);
            $this->service->create($validatedData);

            return $this->returnJsonResponse('New Record Created Successfully');
        }
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): void
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return JsonResponse|void
     */
    public function edit(string $id)
    {
        if (request()->ajax()) {
            $item = $this->service->findOrFail($id);
            $countries = $this->countryService->all()->pluck('name', 'id');
            $cities = $item->country_id ? $this->cityService->allWhere(['country_id' => $item->country_id])->pluck('name', 'id') : collect();

            return $this->returnJsonResponse(data: ['data' => [
                'html' => view('admin.freelancers.form')
                    ->with('title', 'Edit')
                    ->with('item', $item)
                    ->with('actionRoute', route('admin.freelancers.update', $item->id))
                    ->with('actionMethod', 'PATCH')
                    ->with('countries', $countries)
                    ->with('cities', $cities)
                    ->render(),
            ]]);
        }
        abort(404);
    }

    /**
     * @return JsonResponse|void
     */
    // public function update(FreelancerRequest $request, string $id)
    // {
    //     if (request()->ajax()) {
    //         $validatedData = $request->validated();
    //         if ( ! empty($validatedData['password'])) {
    //             $validatedData['password'] = Hash::make($validatedData['password']);
    //         } else {
    //             unset($validatedData['password']);
    //         }
    //         if ( ! empty($validatedData['profile_picture'])) {
    //             $validatedData['profile_picture'] = Storage::disk('public')->put(User::PROFILE_PICTURE_STORAGE_DIRECTORY, $validatedData['profile_picture']);
    //         } else {
    //             unset($validatedData['profile_picture']);
    //         }
    //         $this->service->update($id, $validatedData);

    //         return $this->returnJsonResponse('Record Updated Successfully');
    //     }
    //     abort(404);
    // }

    public function update(FreelancerRequest $request, string $id)
    {
        if ($request->ajax()) {
            $validatedData = $request->validated();
    
            // Password handle
            if (!empty($validatedData['password'])) {
                $validatedData['password'] = Hash::make($validatedData['password']);
            } else {
                unset($validatedData['password']);
            }
    
            // Profile picture handle
            if (!empty($validatedData['profile_picture'])) {
                $validatedData['profile_picture'] = Storage::disk('public')->put(
                    User::PROFILE_PICTURE_STORAGE_DIRECTORY,
                    $validatedData['profile_picture']
                );
            } else {
                unset($validatedData['profile_picture']);
            }
    
            // Update main user data
            $this->service->update($id, $validatedData);
    
            // Handle promoted status
            if ($request->filled('promoted')) {
                $freelancerDetail = \App\Models\FreelancerDetail::where('user_id', $id)->first();
    
                if ($freelancerDetail) {
                    $value = $request->promoted === 'Promoted' ? 'Promoted' : 'Not Promoted';
    
                    $freelancerDetail->update([
                        'promoted' => $value,
                        'promoted_date' => $value === 'Promoted' ? now() : null,
                    ]);
                }
            }
    
            return $this->returnJsonResponse('Record Updated Successfully');
        }
    
        abort(404);
    }
    
    


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (request()->ajax()) {
            try {
                $user = $this->service->findOrFail($id);

                // Check if user can be deleted
                $canDelete = $this->deleteAccountService->canDeleteUser($user);

                if ( ! $canDelete['can_delete']) {
                    return $this->returnJsonResponse(
                        message: 'Cannot delete user: ' . $canDelete['reason'],
                        status: 422
                    );
                }

                // Delete the user account using DeleteAccountService
                $result = $this->deleteAccountService->deleteUserAccount($user);

                Log::info('Admin deleted freelancer account', [
                    'admin_id' => auth('admin')->id(),
                    'deleted_user_id' => $user->id,
                    'deleted_user_email' => $user->email,
                ]);

                return $this->returnJsonResponse('Freelancer account deleted successfully');

            } catch (Exception $e) {
                Log::error('Admin freelancer deletion failed', [
                    'admin_id' => auth('admin')->id(),
                    'user_id' => $id,
                    'error' => $e->getMessage()
                ]);

                return $this->returnJsonResponse(
                    message: 'Failed to delete freelancer account: ' . $e->getMessage(),
                    status: 500,
                    success: false
                );
            }
        }
        abort(404);
    }
}
