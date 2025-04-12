<?php

namespace App\Http\Controllers\API;

use App\Enums\SystemSettingEnum;
use App\Http\Controllers\Controller;
use App\Services\SystemSettingService;
use App\Trait\TransformData;
use Illuminate\Http\JsonResponse;

class ConfigController extends Controller
{
    use TransformData;

    private SystemSettingService $service;

    /**
     * Constructor
     */
    public function __construct(SystemSettingService $service)
    {
        $this->service = $service;
    }

    /**
     * Config
     *
     * @unauthenticated
     */
    public function index(): JsonResponse
    {
        $dbConfigs = $this->service->all();
        $configs = [];
        foreach (SystemSettingEnum::cases() as $case) {
            $config = $dbConfigs->where('key', $case)->first();
            if (SystemSettingEnum::APPLE_LOGIN_CONFIG === $case || SystemSettingEnum::PLAY_STORE_CONFIG === $case || SystemSettingEnum::APP_STORE_CONFIG === $case) {
                $value = json_decode($config?->value);
            } elseif (SystemSettingEnum::COMPANY_LOGO === $case) {
                $value = $config?->company_logo_url;
            } elseif (SystemSettingEnum::MAINTENANCE_MODE === $case) {
                $value = (bool) $config?->value;
            } else {
                $value = $config?->value ?? $case->name;
            }
            $configs[$case->value] = $value;
        }

        $configs['pusher'] = [
            'pusher_app_id' => config('broadcasting.connections.pusher.app_id'),
            'pusher_app_key' => config('broadcasting.connections.pusher.key'),
            'pusher_app_secret' => config('broadcasting.connections.pusher.secret'),
        ];

        return $this->returnJsonResponse(
            data: $configs
        );
    }
}
