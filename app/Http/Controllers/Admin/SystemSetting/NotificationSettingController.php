<?php

namespace App\Http\Controllers\Admin\SystemSetting;

use App\Enums\SystemSettingEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SystemSetting\NotificationSettingRequest;
use App\Services\FirebaseConfigService;
use App\Services\SystemSettingService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationSettingController extends Controller
{
    /**
     * @var SystemSettingService $service
     */
    private SystemSettingService $service;

    /**
     * Constructor
     *
     * @param SystemSettingService $service
     */
    public function __construct(SystemSettingService $service)
    {
        $this->service = $service;
    }

    /**
     * Display Notification Settings Page.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.system-settings.notifications')
            ->with('notificationSettings', $this->service->allWhereIn('key', SystemSettingEnum::notificationSettings()));
    }

    /**
     * Update Notification Settings
     *
     * @param NotificationSettingRequest $request
     * @return RedirectResponse
     * @throws Exception
     */
    public function update(NotificationSettingRequest $request): RedirectResponse
    {
        $this->service->updateNotificationSettings($request->validated());

        return redirect()->back()->with('success', 'Notification settings updated successfully.');
    }

    /**
     * Test Firebase Connection
     *
     * @return JsonResponse
     */
    public function testFirebase(): JsonResponse
    {
        try {
            $firebaseService = app(FirebaseConfigService::class);
            $testResult = $firebaseService->testConfiguration();

            return response()->json([
                'success' => $testResult['valid'],
                'message' => $testResult['message'],
                'data' => $testResult
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Firebase test failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
