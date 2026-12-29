<?php

namespace App\Services\Settings;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SiteSettingsService
{
    public const CACHE_KEY = 'livingword_site_settings';

    public function defaults(): array
    {
        return [
            'ministry_name' => 'LIVINGWORD CHRISTIAN FELLOWSHIP',
            'ministry_short_name' => 'LIVINGWORD',
            'ministry_slogan' => 'Until Men Become!',
            'logo_path' => 'images/livingword-logo-horizontal.png',
            'primary_color' => '#111D30',
            'accent_color' => '#C88A2B',

            'announcement_enabled' => '1',
            'announcement_text' => 'LIVINGWORD CHRISTIAN FELLOWSHIP — UNTIL MEN BECOME! • Explore upcoming programs & weekly highlights',
            'announcement_url' => '/programs',

            'hero_badge' => 'LIVINGWORD CHRISTIAN FELLOWSHIP • Accra, Ghana',
            'hero_title' => 'UNTIL MEN BECOME!',
            'hero_subtitle' => 'A ministry committed to spiritual growth, transformation, and purpose — raising mature believers through the Word, fellowship, and service.',
            'hero_cta_text' => 'Discover Our Ministry',
            'hero_cta_url' => '/about',
            'hero_secondary_cta_text' => 'Upcoming Programs',
            'hero_secondary_cta_url' => '/programs',
            'hero_bg_image' => null,
            'hero_speaker_image' => null,

            'about_vision' => 'A digital home for spiritual growth, fellowship, transformation, and ministry administration — equipping believers to grow into the fullness of Christ.',
            'about_banner_image' => null,

            'contact_address' => 'East Legon, Accra, Ghana',
            'contact_email' => 'ministry@livingword.org',
            'contact_phone' => '+233 24 000 0001',
            'service_times' => "Sunday Transformation Service: 8:30 AM (GMT)\nWednesday Word Study: 6:30 PM\nFriday Intercessory Watch: 6:00 PM",
            'social_facebook' => '',
            'social_youtube' => '',
            'social_instagram' => '',

            'jitsi_domain' => 'https://meet.jit.si',

            'mail_mailer' => env('MAIL_MAILER', 'log'),
            'mail_host' => env('MAIL_HOST', '127.0.0.1'),
            'mail_port' => env('MAIL_PORT', '587'),
            'mail_encryption' => 'tls',
            'mail_username' => '',
            'mail_password' => '',
            'mail_from_address' => env('MAIL_FROM_ADDRESS', 'ministry@livingword.org'),
            'mail_from_name' => env('MAIL_FROM_NAME', 'LIVINGWORD CHRISTIAN FELLOWSHIP'),

            'sms_enabled' => '0',
            'sms_provider' => 'log',
            'sms_sender_id' => 'LIVINGWORD',
            'sms_api_key' => '',
            'sms_api_secret' => '',
            'sms_endpoint_url' => '',
        ];
    }

    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, 3600, function () {
            $stored = Setting::pluck('value', 'key')->toArray();

            return array_merge($this->defaults(), $stored);
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        return $all[$key] ?? $default;
    }

    public function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => is_bool($value) ? ($value ? '1' : '0') : $value]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }
}
