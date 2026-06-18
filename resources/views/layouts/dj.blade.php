<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $pageTitle = $profile->name;
        $pageDescription = trim($profile->tagline ?: $profile->bio ?: $profile->name.' — DJ');
        $canonical = url('/');
        $shareMeta = $shareImageMeta ?? $profile->shareImageMeta();
        $ogImage = $shareMeta['url'] ?? null;
        $accent = $profile->accentHex();
        $schema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'MusicGroup',
            'name' => $profile->name,
            'description' => $pageDescription,
            'url' => $canonical,
            'image' => $ogImage,
            'sameAs' => $profile->schemaSameAs(),
        ]);
    @endphp
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    <title>{{ $pageTitle }}</title>

    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:image:width" content="{{ $shareMeta['width'] }}">
        <meta property="og:image:height" content="{{ $shareMeta['height'] }}">
    @endif

    <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    @if ($ogImage)
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ $ogImage ?? asset('favicon.svg') }}">
    <link rel="manifest" href="{{ route('manifest') }}">

    <link rel="preconnect" href="{{ url('/') }}">
    @if ($profile->heroDeckPreloadUrl())
        <link rel="preload" as="image" href="{{ $profile->heroDeckPreloadUrl() }}" fetchpriority="high">
    @endif
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://api.dicebear.com" crossorigin>
    <link href="https://fonts.bunny.net/css?family=syne:700,800|jetbrains-mono:400,500" rel="stylesheet">
    @vite(['resources/css/dj.css', 'resources/js/dj.js'])
    <style>
        :root {
            --accent: {{ $accent }};
            --neon-blue: {{ $accent }};
            --accent-bright: color-mix(in srgb, {{ $accent }} 42%, #ffffff);
            --accent-deep: color-mix(in srgb, {{ $accent }} 55%, #000000);
            --accent-magenta: color-mix(in srgb, {{ $accent }} 70%, #22d3ee);
            --accent-violet: color-mix(in srgb, {{ $accent }} 40%, #0e7490);
            --neon-blue-soft: color-mix(in srgb, {{ $accent }} 65%, #22d3ee);
            --neon-blue-glow: color-mix(in srgb, {{ $accent }} 38%, #ffffff);
        }
    </style>
    @if ($profile->name)
        <script type="application/ld+json">
            {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endif
    @if (config('dj.analytics_script_url') && config('dj.analytics_domain'))
        <script defer data-domain="{{ config('dj.analytics_domain') }}" src="{{ config('dj.analytics_script_url') }}"></script>
    @endif
</head>
<body
    class="dj-page has-deck-hero"
    data-accent="{{ $accent }}"
    data-dj-name="{{ $profile->name }}"
    data-whatsapp="{{ $whatsappDigits ?? '' }}"
    @if ($profile->booking_enabled && ($bookingUrl ?? null))
        data-booking="1"
        data-booking-template="{{ e(json_encode($bookingMessageTemplate ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE)) }}"
    @endif
>
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('dj-perf-lite');
                if (stored === '1') {
                    document.documentElement.classList.add('perf-lite');
                    return;
                }
                if (stored === '0') {
                    return;
                }
                var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches
                    || window.matchMedia('(prefers-reduced-data: reduce)').matches;
                var cores = navigator.hardwareConcurrency || 8;
                var memory = navigator.deviceMemory || 8;
                var conn = navigator.connection;
                var slowNet = conn && (conn.saveData || conn.effectiveType === 'slow-2g' || conn.effectiveType === '2g');
                if (reduced || cores <= 6 || memory <= 8 || slowNet) {
                    document.documentElement.classList.add('perf-lite');
                }
            } catch (e) {}
        })();
    </script>
    <a href="#hero" class="skip-link mono">Skip to content</a>
    <div class="vignette" aria-hidden="true"></div>

    @yield('content')

    <footer class="site-footer">
        <nav class="site-footer__nav mono" aria-label="Footer">
            @foreach ($navSections as $section)
                <a href="#{{ $section['id'] }}">{{ $section['label'] }}</a>
            @endforeach
            @if (filled($profile->press_kit_url))
                <a href="{{ $profile->press_kit_url }}" target="_blank" rel="noopener noreferrer">Press kit</a>
            @endif
        </nav>
        <p class="site-footer__copy">
            <span class="mono">{{ $profile->name }}</span>
            <span class="footer-dot">◆</span>
            <span class="mono muted">{{ date('Y') }}</span>
            <span class="footer-dot">◆</span>
            <button type="button" id="perf-toggle" class="perf-toggle mono" aria-pressed="false">Lite visuals</button>
        </p>
    </footer>

    @include('dj.partials.mobile-nav')
</body>
</html>
