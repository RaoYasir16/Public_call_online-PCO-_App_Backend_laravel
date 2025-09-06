<?php

namespace App\Services;

use App\Enums\SystemSettingEnum;
use Illuminate\Support\Facades\Cache;

class FirebaseConfigService
{
    /**
     * @var SystemSettingService $systemSettingService
     */
    private SystemSettingService $systemSettingService;

    /**
     * Constructor
     *
     * @param SystemSettingService $systemSettingService
     */
    public function __construct(SystemSettingService $systemSettingService)
    {
        $this->systemSettingService = $systemSettingService;
    }

    /**
     * Get Firebase configuration from system settings
     *
     * @return array|null
     */
    public function getConfig(): ?array
    {
        return Cache::remember('firebase_config', 3600, function () {
            $setting = $this->systemSettingService->firstWhere(['key' => SystemSettingEnum::FIREBASE_CONFIG]);

            if ( ! $setting || ! $setting->value) {
                return null;
            }

            $config = json_decode($setting->value, true);

            // Check if Firebase is enabled
            if ( ! ($config['status'] ?? false)) {
                return null;
            }

            return $config;
        });
    }

    /**
     * Get Firebase configuration for FCM
     *
     * @return array|null
     */
    public function getFCMConfig(): ?array
    {
        $config = $this->getConfig();

        if ( ! $config) {
            return null;
        }

        return [
            'project_id' => $config['project_id'] ?? null,
            'private_key_id' => $config['private_key_id'] ?? null,
            'private_key' => $config['private_key'] ?? null,
            'client_email' => $config['client_email'] ?? null,
            'client_id' => $config['client_id'] ?? null,
            'auth_uri' => $config['auth_uri'] ?? null,
            'token_uri' => $config['token_uri'] ?? null,
            'auth_provider_x509_cert_url' => $config['auth_provider_x509_cert_url'] ?? null,
            'client_x509_cert_url' => $config['client_x509_cert_url'] ?? null,
            'universe_domain' => $config['universe_domain'] ?? null,
            'type' => $config['type'] ?? null,
        ];
    }

    /**
     * Get complete Firebase configuration (all fields)
     *
     * @return array|null
     */
    public function getCompleteConfig(): ?array
    {
        return $this->getConfig();
    }

    /**
     * Check if Firebase is enabled
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        $config = $this->getConfig();
        return null !== $config && ($config['status'] ?? false);
    }

    /**
     * Clear Firebase configuration cache
     *
     * @return void
     */
    public function clearCache(): void
    {
        Cache::forget('firebase_config');
    }

    /**
     * Test Firebase configuration validity
     *
     * @return array
     */
    public function testConfiguration(): array
    {
        $config = $this->getConfig();

        if ( ! $config) {
            return [
                'valid' => false,
                'message' => 'No Firebase configuration found or Firebase is disabled'
            ];
        }

        $requiredFields = ['project_id', 'private_key_id', 'private_key', 'client_email', 'client_id', 'auth_uri', 'token_uri'];
        $missingFields = [];

        foreach ($requiredFields as $field) {
            if (empty($config[$field])) {
                $missingFields[] = $field;
            }
        }

        if ( ! empty($missingFields)) {
            return [
                'valid' => false,
                'message' => 'Missing required fields: ' . implode(', ', $missingFields)
            ];
        }

        // Test private key format
        $privateKey = $config['private_key'];
        if ( ! str_contains($privateKey, '-----BEGIN PRIVATE KEY-----')) {
            return [
                'valid' => false,
                'message' => 'Private key format is invalid'
            ];
        }

        return [
            'valid' => true,
            'message' => 'Firebase configuration is valid',
            'project_id' => $config['project_id'],
            'client_email' => $config['client_email']
        ];
    }
}
