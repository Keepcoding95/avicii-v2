<?php

namespace App\Observers;

use App\Models\DjProfile;

class DjProfileObserver
{
    public function saved(DjProfile $profile): void
    {
        if (! $profile->is_published) {
            return;
        }

        DjProfile::query()
            ->where('id', '!=', $profile->id)
            ->where('is_published', true)
            ->update(['is_published' => false]);
    }
}
