<?php

namespace App\Services\Themes;

use App\Models\AuditLog;
use App\Models\MonthlyTheme;
use Illuminate\Support\Facades\DB;

class ThemeActivationService
{
    /**
     * Activate the theme for the current month/year in Africa/Accra and archive previous active themes.
     */
    public function activateForCurrentMonth(): ?MonthlyTheme
    {
        $now = now('Africa/Accra');
        $year = (int) $now->year;
        $month = (int) $now->month;

        $target = MonthlyTheme::where('year', $year)
            ->where('month', $month)
            ->whereIn('status', ['scheduled', 'published'])
            ->first();

        if (!$target) {
            return null;
        }

        return DB::transaction(function () use ($target, $now) {
            MonthlyTheme::where('status', 'published')
                ->where('id', '!=', $target->id)
                ->update(['status' => 'archived']);

            $target->update([
                'status' => 'published',
                'published_at' => $target->published_at ?? $now,
                'activated_at' => $now,
            ]);

            AuditLog::record('monthly_theme.activated', $target, [
                'year' => $target->year,
                'month' => $target->month,
            ]);

            return $target;
        });
    }

    /**
     * Resolve the active theme for the current month/year in Africa/Accra (query-level safety).
     */
    public function currentActiveTheme(): ?MonthlyTheme
    {
        $now = now('Africa/Accra');

        return MonthlyTheme::with(['weeklyHighlights' => fn ($q) => $q->published()])
            ->where('year', (int) $now->year)
            ->where('month', (int) $now->month)
            ->where('status', 'published')
            ->first();
    }
}
