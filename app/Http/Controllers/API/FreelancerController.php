<?php

namespace App\Http\Controllers\API;

use App\Enums\User\UserStatus;
use App\Enums\User\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\Freelancer\SearchRequest;
use App\Services\UserService;
use App\Trait\TransformData;
use App\Transformers\API\FreelancerTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class FreelancerController extends Controller
{
    use TransformData;

    /**
     * @var UserService $service
     */
    private UserService $service;

    /**
     * @param UserService $service
     */
    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    /**
     * Freelancers List
     *
     * @return JsonResponse
     */
    public function index(SearchRequest $request): JsonResponse
    {
        $validatedRequest = $request->validated();

        $conditions = [
            ['user_type', '=', UserTypeEnum::FREELANCER->value],
            ['status', '=', UserStatus::ACTIVE->value],
            ['temporary_disabled', '=', false],
            ['id', '!=', Auth::id()]
        ];

        $query = $this->service->repository->model->newQuery()->where($conditions);

        if (isset($validatedRequest['keyword'])) {
            if (is_numeric($validatedRequest['keyword'])) {
                $query->where('id', 'like', '%' . (int)$validatedRequest['keyword'] . '%');
            } else {
                $query->where('name', 'like', '%' . $validatedRequest['keyword'] . '%');
            }
        }

        if (isset($validatedRequest['category_id'])) {
            $query->whereHas('freelancerDetail', function ($q) use ($validatedRequest): void {
                $q->where('category_id', '=', $validatedRequest['category_id']);
            });
        }

        $relations = ['location', 'freelancerDetail.category', 'portfolio'];
        $freelancers = $query->with($relations)->get();

        return $this->returnJsonResponse(
            data: $this->transformCollection($freelancers, new FreelancerTransformer())['data'],
            onlyData: true
        );
    }

    /**
     * Freelancer Details
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id = 0): JsonResponse
    {
        $freelancer = $this->service->findOrFail($id, ['portfolio', 'reviews', 'freelancerDetail']);
        return $this->returnJsonResponse(
            data: $this->transformModel($freelancer, new FreelancerTransformer())['data'],
            onlyData: true,
        );
    }
}
