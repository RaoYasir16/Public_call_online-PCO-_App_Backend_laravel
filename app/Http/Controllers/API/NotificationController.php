<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use App\Trait\TransformData;
use App\Transformers\API\NotificationTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    use TransformData;

    /**
     * @var NotificationService $service
     */
    private NotificationService $service;

    /**
     * @param NotificationService $service
     */
    public function __construct(NotificationService $service)
    {
        $this->service = $service;
    }

    /**
     * Get Notifications
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $notifications = $this->service->orderBy('created_at', 'DESC', [['user_id', '=', Auth::id()]]);

        return $this->returnJsonResponse(data: $this->transformCollection($notifications, NotificationTransformer::class)['data'], onlyData: true);
    }
}
