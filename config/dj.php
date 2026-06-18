<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Privacy-friendly analytics (e.g. Plausible)
    |--------------------------------------------------------------------------
    |
    | Set ANALYTICS_URL in .env to your script host, e.g.:
    | https://plausible.io/js/script.js
    |
    */
    'analytics_script_url' => env('ANALYTICS_URL'),

    'analytics_domain' => env('ANALYTICS_DOMAIN', null),

    /*
    |--------------------------------------------------------------------------
    | Primary live site profile
    |--------------------------------------------------------------------------
    |
    | When several profiles are published, the one matching this slug is used
    | on the public site and as the default in Filament. Matches DJ_SEED_SLUG.
    |
    */
    'primary_slug' => env('DJ_SEED_SLUG', 'dj'),

];
