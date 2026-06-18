<?php

use App\Models\DjProfile;
use App\Models\SocialLink;

require __DIR__.'/../../vendor/autoload.php';

$app = require_once __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$profile = DjProfile::query()->first();

if (! $profile) {
    echo "No DJ profile found.\n";
    exit(1);
}

$links = [
    ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/', 'sort_order' => 1],
    ['platform' => 'tiktok', 'label' => 'TikTok', 'url' => 'https://tiktok.com/', 'sort_order' => 2],
    ['platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com/', 'sort_order' => 3],
    ['platform' => 'soundcloud', 'label' => 'SoundCloud', 'url' => 'https://soundcloud.com/', 'sort_order' => 4],
    ['platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com/', 'sort_order' => 5],
];

foreach ($links as $data) {
    SocialLink::query()->updateOrCreate(
        [
            'dj_profile_id' => $profile->id,
            'platform' => $data['platform'],
        ],
        [
            ...$data,
            'is_active' => true,
        ]
    );
}

echo 'Social links updated: '.$profile->socialLinks()->count()." platforms.\n";
