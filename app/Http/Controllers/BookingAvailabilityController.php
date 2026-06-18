<?php

namespace App\Http\Controllers;

use App\Support\BookingAvailability;
use App\Support\PublicSite;
use Illuminate\Http\JsonResponse;

class BookingAvailabilityController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $profile = PublicSite::publishedProfile();

        if (! $profile) {
            return response()->json(['blocked' => [], 'suggested' => []]);
        }

        return response()->json([
            'blocked' => BookingAvailability::blockedDates($profile),
            'suggested' => BookingAvailability::suggestedDates($profile),
        ]);
    }
}
