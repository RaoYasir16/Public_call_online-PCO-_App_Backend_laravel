<?php

namespace App\Enums;

enum SystemSettingEnum: string
{
    // Business Settings Enums
    case COMPANY_NAME = 'company_name';
    case COMPANY_LOGO = 'company_logo';
    case COMPANY_ADDRESS = 'company_address';
    case COMPANY_PHONE = 'company_phone';
    case COMPANY_EMAIL = 'company_email';
    case COMPANY_WHATSAPP = 'company_whatsapp';

    // Content Enums
    case TERMS_AND_CONDITIONS = 'terms_and_conditions';
    case PRIVACY_POLICY = 'privacy_policy';
    case ABOUT_US = 'about_us';

    // APPS Settings Enums
    case PLAY_STORE_CONFIG = 'play_store_config';
    case APP_STORE_CONFIG = 'app_store_config';

    // Social Login Enums
    case APPLE_LOGIN_CONFIG = 'apple_login_config';
    case GOOGLE_LOGIN_CONFIG = 'google_login_config';

    // Other Settings Enums
    case MAINTENANCE_MODE = 'maintenance_mode';
    case TIME_FORMAT = 'time_format';
    case CURRENCY_SYMBOL_POSITION = 'currency_symbol_position';
    case CURRENCY_SYMBOL = 'currency_symbol';

    // Notification Settings Enums
    case FIREBASE_CONFIG = 'firebase_config';

    /**
     * Business Settings Enums
     *
     * @return SystemSettingEnum[]
     */
    public static function businessSettings(): array
    {
        return [
            self::COMPANY_LOGO,
            self::COMPANY_NAME,
            self::COMPANY_PHONE,
            self::COMPANY_EMAIL,
            self::COMPANY_WHATSAPP,
            self::COMPANY_ADDRESS,
        ];
    }

    /**
     * Content Enums
     *
     * @return SystemSettingEnum[]
     */
    public static function contentSettings(): array
    {
        return [
            self::TERMS_AND_CONDITIONS,
            self::PRIVACY_POLICY,
            self::ABOUT_US
        ];
    }

    /**
     * App Settings Enums
     *
     * @return SystemSettingEnum[]
     */
    public static function appsSettings(): array
    {
        return [
            self::MAINTENANCE_MODE,
            self::APP_STORE_CONFIG,
            self::PLAY_STORE_CONFIG
        ];
    }

    /**
     * Social Login Enums
     *
     * @return SystemSettingEnum[]
     */
    public static function socialLogin(): array
    {
        return [
            self::APPLE_LOGIN_CONFIG,
            self::GOOGLE_LOGIN_CONFIG
        ];
    }

    /**
     * Other Settings Enums
     *
     * @return SystemSettingEnum[]
     */
    public static function otherSettings(): array
    {
        return [
            self::TIME_FORMAT,
            self::CURRENCY_SYMBOL,
            self::CURRENCY_SYMBOL_POSITION
        ];
    }

    /**
     * Notification Settings Enums
     *
     * @return SystemSettingEnum[]
     */
    public static function notificationSettings(): array
    {
        return [
            self::FIREBASE_CONFIG
        ];
    }

    public function label(): string
    {
        return match ($this) {
            self::COMPANY_NAME => "Company Name",
            self::COMPANY_LOGO => "Company Logo",
            self::COMPANY_ADDRESS => "Company Address",
            self::COMPANY_PHONE => "Company Phone",
            self::COMPANY_EMAIL => "Company Email",
            self::COMPANY_WHATSAPP => "Company Whatsapp",
            self::TERMS_AND_CONDITIONS => "Terms and Conditions",
            self::PRIVACY_POLICY => "Privacy Policy",
            self::ABOUT_US => "About Us",
            self::PLAY_STORE_CONFIG => "Play Store Config",
            self::APP_STORE_CONFIG => "App Store Config",
            self::APPLE_LOGIN_CONFIG => "Apple Login Config",
            self::GOOGLE_LOGIN_CONFIG => "Google Login Config",
            self::MAINTENANCE_MODE => "Maintenance Mode",
            self::TIME_FORMAT => "Time Format",
            self::CURRENCY_SYMBOL_POSITION => "Currency Symbol Position",
            self::CURRENCY_SYMBOL => "Currency Symbol",
            self::FIREBASE_CONFIG => "Firebase Configuration",
        };
    }
}
