<?php

use App\Models\DjProfile;
use App\Models\Track;

require __DIR__.'/../../vendor/autoload.php';

$app = require_once __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$profile = DjProfile::query()->first();

if (! $profile) {
    echo "No DJ profile found.\n";
    exit(1);
}

$tracks = [
    [
        'title' => 'Columbiana — Afro Latin Remix',
        'soundcloud_url' => 'https://soundcloud.com/djkalaofficialsc/columbianadjkalaafrolatinremix',
        'sort_order' => 1,
        'is_featured' => true,
    ],
    [
        'title' => 'Hora Fetelor — John Trend & Kataa Remix',
        'soundcloud_url' => 'https://soundcloud.com/john-trend/irina-rimes-hora-fetelor-john-trend-kataa-remix',
        'sort_order' => 2,
        'is_featured' => false,
    ],
    [
        'title' => 'Drinkee — Deepoow Afro House Remix',
        'soundcloud_url' => 'https://soundcloud.com/deepoow/sofi-tukker-drinkee-deepoow',
        'sort_order' => 3,
        'is_featured' => false,
    ],
];

$existing = $profile->tracks()->orderBy('sort_order')->get();

foreach ($tracks as $index => $data) {
    if (isset($existing[$index])) {
        $existing[$index]->update($data);
    } else {
        Track::query()->create([
            ...$data,
            'dj_profile_id' => $profile->id,
            'is_active' => true,
        ]);
    }
}

echo 'Updated '.$profile->tracks()->count()." tracks for {$profile->name}.\n";
