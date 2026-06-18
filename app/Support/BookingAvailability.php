<?php

namespace App\Support;

use App\Models\BlockedDate;
use App\Models\DjProfile;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BookingAvailability
{
    /**
     * @return list<string> Y-m-d dates that cannot be booked
     */
    public static function blockedDates(DjProfile $profile): array
    {
        $fromGigs = $profile->gigDates()
            ->where('is_active', true)
            ->where('event_date', '>=', now()->toDateString())
            ->pluck('event_date')
            ->map(fn ($date) => $date->format('Y-m-d'));

        $manual = BlockedDate::query()
            ->where('dj_profile_id', $profile->id)
            ->where('is_active', true)
            ->where('block_date', '>=', now()->toDateString())
            ->pluck('block_date')
            ->map(fn ($date) => $date->format('Y-m-d'));

        return $fromGigs
            ->merge($manual)
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    public static function isBlocked(DjProfile $profile, string $date): bool
    {
        return in_array($date, self::blockedDates($profile), true);
    }

    /**
     * @return list<string> Next open dates (Y-m-d) for quick-pick chips
     */
    public static function suggestedDates(DjProfile $profile, int $limit = 4): array
    {
        $blocked = collect(self::blockedDates($profile));
        $suggestions = collect();
        $cursor = now()->startOfDay()->addDay();

        while ($suggestions->count() < $limit && $cursor->lte(now()->addMonths(8))) {
            if ($cursor->isWeekend() && ! $blocked->contains($cursor->format('Y-m-d'))) {
                $suggestions->push($cursor->format('Y-m-d'));
            }
            $cursor->addDay();
        }

        if ($suggestions->count() < $limit) {
            $cursor = now()->startOfDay()->addDay();
            while ($suggestions->count() < $limit && $cursor->lte(now()->addMonths(8))) {
                $date = $cursor->format('Y-m-d');
                if (! $blocked->contains($date) && ! $suggestions->contains($date)) {
                    $suggestions->push($date);
                }
                $cursor->addDay();
            }
        }

        return $suggestions->values()->all();
    }

    public static function formatChipLabel(string $ymd): string
    {
        return Carbon::parse($ymd)->format('j M');
    }
}
