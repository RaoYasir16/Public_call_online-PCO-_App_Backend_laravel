<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\CustomerDataTable;
use App\Enums\User\UserStatus;
use App\Enums\User\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CustomerRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    private UserService $service;

    /**
     * Constructor
     */
    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(CustomerDataTable $dataTable)
    {
        return $dataTable->render('admin.customers.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return JsonResponse|void
     */
    public function create()
    {
        if (request()->ajax()) {
            return $this->returnJsonResponse(data: ['data' => [
                'html' => view('admin.customers.form')
                    ->with('title', 'Create New')
                    ->with('actionRoute', route('admin.customers.store'))
                    ->with('actionMethod', 'POST')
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
    public function store(CustomerRequest $request)
    {
        if (request()->ajax()) {
            $validatedData = $request->validated();
            $validatedData['password'] = Hash::make($validatedData['password']);
            $validatedData['user_type'] = UserTypeEnum::CUSTOMER;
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

            return $this->returnJsonResponse(data: ['data' => [
                'html' => view('admin.customers.form')
                    ->with('title', 'Edit')
                    ->with('item', $item)
                    ->with('actionRoute', route('admin.customers.update', $item->id))
                    ->with('actionMethod', 'PATCH')
                    ->render(),
            ]]);
        }
        abort(404);
    }

    /**
     * @return JsonResponse|void
     */
    public function update(CustomerRequest $request, string $id)
    {
        if (request()->ajax()) {
            $validatedData = $request->validated();
            if ( ! empty($validatedData['password'])) {
                $validatedData['password'] = Hash::make($validatedData['password']);
            } else {
                unset($validatedData['password']);
            }
            if ( ! empty($validatedData['profile_picture'])) {
                $validatedData['profile_picture'] = Storage::disk('public')->put(User::PROFILE_PICTURE_STORAGE_DIRECTORY, $validatedData['profile_picture']);
            } else {
                unset($validatedData['profile_picture']);
            }
            $this->service->update($id, $validatedData);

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
            $this->service->delete($id);

            return $this->returnJsonResponse('Record Updated Successfully');
        }
        abort(404);
    }
}
