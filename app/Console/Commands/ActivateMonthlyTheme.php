<?php

namespace App\Console\Commands;

use App\Services\Themes\ThemeActivationService;
use Illuminate\Console\Command;

class ActivateMonthlyTheme extends Command
{
    protected $signature = 'themes:activate';

    protected $description = 'Activate the scheduled monthly theme for the current month in Africa/Accra';

    public function handle(ThemeActivationService $service): int
    {
        $theme = $service->activateForCurrentMonth();

        if ($theme) {
            $this->info("Activated monthly theme: {$theme->title} ({$theme->month}/{$theme->year})");
        } else {
            $this->warn('No scheduled or published theme found for the current month.');
        }

        return self::SUCCESS;
    }
}
