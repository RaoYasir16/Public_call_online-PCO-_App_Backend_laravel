<?php

namespace Database\Seeders;

use App\Enums\SystemSettingEnum;
use App\Services\SystemSettingService;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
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
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (SystemSettingEnum::cases() as $case) {
            $value = $case->name;
            if (SystemSettingEnum::COMPANY_LOGO === $case) {
                $value = 'logo.png';
            } elseif (SystemSettingEnum::APPLE_LOGIN_CONFIG === $case) {
                $value = json_encode([
                    'login_medium' => 'apple',
                    'status' => true,
                    'client_id' => 'XXXXXX',
                    'team_id' => 'XXXXXX',
                    'key' => 'XXXXXX',
                    'service_file' => 'XXXXXX',
                ]);
            } elseif (SystemSettingEnum::GOOGLE_LOGIN_CONFIG === $case) {
                $value = json_encode([
                    'login_medium' => 'google',
                    'status' => true,
                ]);
            } elseif (SystemSettingEnum::MAINTENANCE_MODE === $case) {
                $value = false;
            } elseif (SystemSettingEnum::TIME_FORMAT === $case) {
                $value = 12;
            } elseif (SystemSettingEnum::PLAY_STORE_CONFIG === $case) {
                $value = json_encode([
                    "status" => true,
                    "link" => "https://play.google.com/store/apps/details?id=com.example",
                    "min_version" => "1.0.0",
                ]);
            } elseif (SystemSettingEnum::APP_STORE_CONFIG === $case) {
                $value = json_encode([
                    "status" => true,
                    "link" => "https://apps.apple.com/us/app/your-app-name/id1234567890",
                    "min_version" => "1.0.0",
                ]);
            }
            $this->service->updateOrCreate(['key' => $case->value], ['value' => $value]);
        }
    }
}
