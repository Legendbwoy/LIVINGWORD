<?php

namespace App\Providers;

use App\Services\Meetings\JitsiMeetingProvider;
use App\Services\Meetings\MeetingProviderInterface;
use App\Services\Settings\SiteSettingsService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MeetingProviderInterface::class, JitsiMeetingProvider::class);
    }

    public function boot(SiteSettingsService $settings): void
    {
        View::composer('*', function ($view) use ($settings) {
            if (Schema::hasTable('settings')) {
                $view->with('siteSettings', $settings->all());
            } else {
                $view->with('siteSettings', $settings->defaults());
            }
        });
    }
}
