<?php

namespace App\Providers;

use App\Services\Comms\SmsManager;
use App\Services\Comms\SmsProviderInterface;
use App\Services\Meetings\JitsiMeetingProvider;
use App\Services\Meetings\MeetingProviderInterface;
use App\Services\Settings\SiteSettingsService;
use App\Services\System\DatabaseBootstrapService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MeetingProviderInterface::class, JitsiMeetingProvider::class);
        $this->app->bind(SmsProviderInterface::class, SmsManager::class);
    }

    public function boot(SiteSettingsService $settings, DatabaseBootstrapService $bootstrap): void
    {
        $bootstrap->ensureInitialized();

        try {
            if (!app()->runningUnitTests() && Schema::hasTable('settings')) {
                $all = $settings->all();

                if (!empty($all['mail_mailer'])) {
                    config([
                        'mail.default' => $all['mail_mailer'],
                        'mail.mailers.smtp.host' => $all['mail_host'] ?? config('mail.mailers.smtp.host'),
                        'mail.mailers.smtp.port' => $all['mail_port'] ?? config('mail.mailers.smtp.port'),
                        'mail.mailers.smtp.encryption' => ($all['mail_encryption'] ?? 'tls') === 'none' ? null : ($all['mail_encryption'] ?? 'tls'),
                        'mail.mailers.smtp.username' => $all['mail_username'] ?? config('mail.mailers.smtp.username'),
                        'mail.mailers.smtp.password' => $all['mail_password'] ?: config('mail.mailers.smtp.password'),
                        'mail.from.address' => $all['mail_from_address'] ?? config('mail.from.address'),
                        'mail.from.name' => $all['mail_from_name'] ?? config('mail.from.name'),
                    ]);
                }
            }
        } catch (\Throwable) {
            // Skip database-backed settings during build/install when database is not yet initialized.
        }

        View::composer('*', function ($view) use ($settings) {
            try {
                if (Schema::hasTable('settings')) {
                    $view->with('siteSettings', $settings->all());
                    return;
                }
            } catch (\Throwable) {
            }

            $view->with('siteSettings', $settings->defaults());
        });
    }
}
