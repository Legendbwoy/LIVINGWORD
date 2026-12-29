<?php

namespace App\Services\System;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

class DatabaseBootstrapService
{
    private static bool $checked = false;

    public function ensureInitialized(): void
    {
        if (self::$checked || app()->runningUnitTests() || app()->runningInConsole()) {
            return;
        }

        self::$checked = true;

        try {
            if (config('database.default') === 'sqlite') {
                $dbPath = config('database.connections.sqlite.database');
                if ($dbPath && $dbPath !== ':memory:' && !file_exists($dbPath)) {
                    $dir = dirname($dbPath);
                    if (!is_dir($dir)) {
                        @mkdir($dir, 0755, true);
                    }
                    @touch($dbPath);
                }
            }

            if (!Schema::hasTable('users') || !Schema::hasTable('settings')) {
                Artisan::call('migrate', ['--force' => true]);
                Artisan::call('db:seed', ['--force' => true]);
            }

            if (!file_exists(public_path('storage'))) {
                Artisan::call('storage:link');
            }
        } catch (\Throwable) {
            // Fail gracefully; normal DB error handling applies if connection is misconfigured.
        }
    }
}
