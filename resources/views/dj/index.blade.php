@extends('layouts.dj')

@php
    $sectionNum = fn (string $id): string => collect($navSections)->firstWhere('id', $id)['num'] ?? '01';
@endphp

@section('content')
    @include('dj.partials.section-nav', ['navClass' => 'section-nav section-nav--desktop'])

    <main id="main">
        <section id="hero" class="section hero hero--deck reveal">
            <div class="hero-deck-scene" aria-hidden="true">
                <div class="hero-deck-backdrop">
                    @if (($heroDeckBackdrop['type'] ?? '') === 'picture')
                        <picture>
                            @if ($heroDeckBackdrop['webp'] ?? null)
                                <source type="image/webp" srcset="{{ $heroDeckBackdrop['webp'] }}">
                            @endif
                            <source
                                media="(min-width: 1280px)"
                                srcset="{{ $heroDeckBackdrop['url'] }}"
                            >
                            <img
                                class="hero-deck-photo"
                                src="{{ $heroDeckBackdrop['url'] }}"
                                alt=""
                                width="1536"
                                height="1024"
                                sizes="100vw"
                                decoding="async"
                                fetchpriority="high"
                            >
                        </picture>
                    @else
                        <img
                            class="hero-deck-photo"
                            src="{{ $heroDeckBackdrop['url'] }}"
                            alt=""
                            width="1536"
                            height="1024"
                            sizes="100vw"
                            decoding="async"
                            fetchpriority="high"
                        >
                    @endif
                </div>
                <div class="hero-deck-lights">
                    <div class="hero-deck-haze"></div>
                    <div class="hero-deck-rim hero-deck-rim--left"></div>
                    <div class="hero-deck-rim hero-deck-rim--right"></div>
                    <div class="hero-deck-led-strip"></div>
                    <div class="hero-deck-vu" aria-hidden="true">
                        @for ($i = 0; $i < 10; $i++)
                            <span class="hero-deck-vu-bar" style="--vu-i: {{ $i }}"></span>
                        @endfor
                    </div>
                    <div class="hero-deck-spot hero-deck-spot--a"></div>
                    <div class="hero-deck-spot hero-deck-spot--b"></div>
                </div>
                <div class="hero-deck-vignette"></div>
            </div>
            <div class="hero-inner hero-inner--deck">
                <div class="hero-status mono animate-fade-in-down" aria-hidden="true">
                    <span class="hero-status__led"></span>
                    <span>On the decks</span>
                </div>
                <div class="hero-headlines hero-headlines--neon">
                    <h1 class="hero-headline hero-headline--1">{{ $profile->name ?: 'DJ NAME' }}</h1>
                    <h1 class="hero-headline hero-headline--2">{{ $profile->tagline ?: 'Your night. Your sound.' }}</h1>
                </div>
                @if (filled($profile->credibility_line))
                    <p class="hero-credibility mono animate-fade-in-up anim-delay-300">{{ $profile->credibility_line }}</p>
                @endif
                <p class="hero-slogan animate-fade-in-up anim-delay-500">
                    {{ $profile->bio ?: 'Club energy · Festival ready · Book the next set' }}
                </p>
                @if ($heroMediaUrl ?? null)
                    <div class="hero-dj-frame hero-dj-frame--neon hero-dj-motion @if($heroMediaIsVideo ?? false) hero-dj-frame--video @endif">
                        <div class="hero-dj-glow" aria-hidden="true"></div>
                        <div class="hero-dj-photo-wrap">
                            @if ($heroMediaIsVideo ?? false)
                                <video
                                    class="hero-dj-photo hero-dj-video"
                                    muted
                                    loop
                                    playsinline
                                    preload="metadata"
                                    data-autoplay="1"
                                    @if ($heroPosterUrl ?? null) poster="{{ $heroPosterUrl }}" @endif
                                    aria-label="{{ $profile->name }}"
                                >
                                    <source src="{{ $heroMediaUrl }}" type="video/mp4">
                                </video>
                            @else
                                <img
                                    src="{{ $heroMediaUrl }}"
                                    alt="{{ $profile->name }}"
                                    class="hero-dj-photo"
                                    width="480"
                                    height="640"
                                    loading="eager"
                                    decoding="async"
                                >
                            @endif
                        </div>
                        <svg class="hero-dj-neon-svg" viewBox="0 0 400 533" preserveAspectRatio="none" aria-hidden="true">
                            <rect class="hero-dj-neon-stroke" x="2" y="2" width="396" height="529" rx="14" ry="14" pathLength="100" />
                        </svg>
                    </div>
                @endif
                <div class="hero-actions animate-fade-in-up anim-delay-800">
                    @if (!empty($signalTracks))
                        <a href="#music" class="btn btn-primary btn-glow">Listen</a>
                    @endif
                    @if ($profile->booking_enabled && $bookingUrl)
                        <a href="#booking" class="btn btn-ghost">{{ $profile->booking_cta_label }}</a>
                    @endif
                </div>
            </div>
        </section>

        @if (!empty($signalTracks))
            <section id="music" class="section music music--archive reveal">
                <header class="section-header music-header">
                    <span class="section-index mono">{{ $sectionNum('music') }}</span>
                    <h2 class="section-title">Signal Archive</h2>
                    <p class="section-sub">Stream from the deck</p>
                </header>
                <div class="signal-list">
                    @foreach ($signalTracks as $track)
                        <article
                            class="signal-track @if($track['is_featured']) signal-track--featured @endif"
                            style="--signal-i: {{ $loop->index }}"
                        >
                            <div class="signal-track__glow" aria-hidden="true"></div>
                            <header class="signal-track__head">
                                <span class="signal-track__num mono">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="signal-track__meta">
                                    <h3 class="signal-track__title">{{ $track['title'] }}</h3>
                                    @if (!empty($track['subtitle']))
                                        <p class="signal-track__artist">{{ $track['subtitle'] }}</p>
                                    @endif
                                </div>
                                @if ($track['is_featured'])
                                    <span class="signal-track__badge mono">Featured</span>
                                @endif
                            </header>
                            <div class="signal-track__player">
                                <div class="signal-track__loader" aria-hidden="true">
                                    <span class="signal-track__loader-pulse"></span>
                                </div>
                                <iframe
                                    title="{{ $track['title'] }} — SoundCloud"
                                    width="100%"
                                    height="152"
                                    scrolling="no"
                                    frameborder="no"
                                    allow="autoplay"
                                    data-lazy-src="{{ $track['embed_url'] }}"
                                    loading="lazy"
                                ></iframe>
                            </div>
                            <p class="signal-track__external">
                                <a
                                    href="{{ $track['soundcloud_url'] }}"
                                    class="signal-track__link mono"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >Open on SoundCloud →</a>
                            </p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($galleryImages->isNotEmpty() || ($galleryVideos ?? collect())->isNotEmpty())
            <section id="gallery" class="section gallery reveal">
                <header class="section-header">
                    <span class="section-index mono">{{ $sectionNum('gallery') }}</span>
                    <h2 class="section-title">Event Gallery</h2>
                    <p class="section-sub">Scenes from events and live clips</p>
                </header>
                <div class="gallery-grid">
                    @if (($galleryVideos ?? collect())->isNotEmpty())
                        <div class="gallery-video-deck" id="gallery-video-carousel" data-gallery-video-deck>
                            <div class="gallery-video-deck__corners" aria-hidden="true"></div>
                            <div class="gallery-video-deck__glow" aria-hidden="true"></div>
                            <div class="gallery-video-deck__scan" aria-hidden="true"></div>
                            <div class="gallery-video-deck__viewport">
                                <video class="gallery-video-deck__player" muted autoplay playsinline preload="auto" aria-hidden="true"></video>
                                @foreach (($galleryVideos ?? collect()) as $video)
                                    <button
                                        type="button"
                                        class="gallery-item gallery-item--video gallery-video-card @if($loop->first) is-active @endif"
                                        data-gallery-video-src="{{ $video['url'] }}"
                                        data-gallery-video-type="{{ $video['mime'] }}"
                                        data-gallery-caption=""
                                        data-preview-seconds="10"
                                        style="--gallery-i: {{ $loop->index }}"
                                    >
                                    </button>
                                @endforeach
                            </div>
                            <div class="gallery-video-deck__hud mono">
                                <div class="gallery-video-deck__hud-left">
                                    <span class="gallery-video-deck__label">TRANSMISSION · CLIPS</span>
                                    <span class="gallery-video-deck__counter" data-gallery-counter>01 / {{ str_pad((string) (($galleryVideos ?? collect())->count()), 2, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <span class="gallery-video-deck__live">
                                    <span class="gallery-video-deck__led" aria-hidden="true"></span>
                                    LIVE LOOP
                                </span>
                            </div>
                            @if (($galleryVideos ?? collect())->count() > 1)
                                <div class="gallery-video-deck__progress" aria-hidden="true">
                                    <span class="gallery-video-deck__progress-fill" data-gallery-progress></span>
                                </div>
                            @endif
                            @if (($galleryVideos ?? collect())->count() > 1)
                                <div class="gallery-video-deck__ticks" data-gallery-ticks role="tablist" aria-label="Video previews"></div>
                            @endif
                        </div>
                    @endif

                    @foreach ($galleryImages as $image)
                        <button
                            type="button"
                            class="gallery-item"
                            data-gallery-src="{{ $image->imageUrl() }}"
                            data-gallery-caption="{{ $image->caption }}"
                            style="--gallery-i: {{ (($galleryVideos ?? collect())->count()) + $loop->index }}"
                        >
                            <img
                                src="{{ $image->imageUrl() }}"
                                alt="{{ $image->caption ?: $profile->name.' gallery' }}"
                                width="400"
                                height="400"
                                loading="lazy"
                                decoding="async"
                            >
                            @if ($image->caption)
                                <span class="gallery-item__caption mono">{{ $image->caption }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($gigDates->isNotEmpty())
            <section id="dates" class="section section--compact dates reveal">
                <header class="section-header section-header--inline">
                    <div>
                        <span class="section-index mono">{{ $sectionNum('dates') }}</span>
                        <h2 class="section-title">On the Map</h2>
                        <p class="section-sub">Catch the next signal live</p>
                    </div>
                    @if ($profile->booking_enabled && $bookingUrl)
                        <a href="#booking" class="dates-header-cta mono">Book a date →</a>
                    @endif
                </header>
                <ul class="dates-strip" data-count="{{ $gigDates->count() }}">
                    @foreach ($gigDates as $gig)
                        <li class="dates-card" style="--date-i: {{ $loop->index }}">
                            <span class="dates-card__when mono">{{ $gig->formattedDate() }}</span>
                            <span class="dates-card__pulse" aria-hidden="true"></span>
                            @if ($gig->url)
                                <a href="{{ $gig->url }}" class="dates-card__venue" target="_blank" rel="noopener noreferrer">
                                    {{ $gig->displayLocation() }}
                                </a>
                            @else
                                <span class="dates-card__venue">{{ $gig->displayLocation() }}</span>
                            @endif
                            <span class="dates-card__tag mono">Live</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($profile->socialLinks->isNotEmpty())
            <section id="channels" class="section channels reveal">
                <header class="section-header">
                    <span class="section-index mono">{{ $sectionNum('channels') }}</span>
                    <h2 class="section-title">Channels</h2>
                    <p class="section-sub">Tap into the network</p>
                </header>
                <div class="linktree">
                    @foreach ($profile->socialLinks as $link)
                        <a
                            href="{{ $link->url }}"
                            class="linktree-item magnetic"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-platform="{{ $link->platform }}"
                            style="--link-i: {{ $loop->index }}"
                        >
                            <span class="linktree-item__icon">
                                <x-social-icon :platform="$link->platform" />
                            </span>
                            <span class="linktree-item__text">
                                <span class="linktree-item__label">{{ $link->displayLabel() }}</span>
                                @if ($handle = $link->handle())
                                    <span class="linktree-item__handle mono">{{ $handle }}</span>
                                @endif
                            </span>
                            <span class="linktree-item__arrow mono" aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($testimonials->isNotEmpty())
            <section id="voices" class="section section--compact voices reveal">
                <header class="section-header">
                    <span class="section-index mono">{{ $sectionNum('voices') }}</span>
                    <h2 class="section-title">Voices</h2>
                    <p class="section-sub">From the floor</p>
                </header>
                <div class="voices-deck" id="voices-carousel" data-voices-carousel aria-roledescription="carousel">
                    <div class="voices-deck__frame">
                        <div class="voices-deck__corners" aria-hidden="true"></div>
                        <div class="voices-deck__glow" aria-hidden="true"></div>
                        <div class="voices-deck__scan" aria-hidden="true"></div>
                        <div class="voices-deck__viewport">
                            @foreach ($testimonials as $item)
                                <blockquote
                                    class="voice-slide"
                                    aria-roledescription="slide"
                                    @if ($loop->first) aria-hidden="false" @else aria-hidden="true" @endif
                                >
                                    <div class="voice-slide__inner">
                                        <span class="voice-slide__sig mono" aria-hidden="true">RX · VOICE LOG</span>
                                        <span class="voice-slide__index mono">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $testimonials->count(), 2, '0', STR_PAD_LEFT) }}</span>
                                        <div class="voice-slide__avatar-wrap">
                                            <span class="voice-slide__ring" aria-hidden="true"></span>
                                            <span class="voice-slide__ring voice-slide__ring--b" aria-hidden="true"></span>
                                            <img
                                                class="voice-slide__avatar"
                                                src="{{ $item->avatarUrl() }}"
                                                alt=""
                                                width="72"
                                                height="72"
                                                loading="lazy"
                                                decoding="async"
                                            >
                                        </div>
                                        <p class="voice-slide__quote">
                                            <span class="voice-slide__glyph" aria-hidden="true">“</span>
                                            {{ $item->quote }}
                                            <span class="voice-slide__glyph voice-slide__glyph--end" aria-hidden="true">”</span>
                                        </p>
                                        <footer class="voice-slide__meta mono">
                                            <cite>{{ $item->author }}</cite>
                                            @if ($item->role)
                                                <span class="voice-slide__role">{{ $item->role }}</span>
                                            @endif
                                        </footer>
                                    </div>
                                </blockquote>
                            @endforeach
                            <button type="button" class="voices-deck__side-btn voices-deck__side-btn--prev" data-voices-prev aria-label="Previous testimonial">
                                <span aria-hidden="true">‹</span>
                            </button>
                            <button type="button" class="voices-deck__side-btn voices-deck__side-btn--next" data-voices-next aria-label="Next testimonial">
                                <span aria-hidden="true">›</span>
                            </button>
                        </div>
                        <div class="voices-deck__hud mono">
                            <div class="voices-deck__hud-left">
                                <span class="voices-deck__label">SIGNAL · VOICES</span>
                                <span class="voices-deck__counter" data-voices-counter>01 / {{ str_pad((string) $testimonials->count(), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="voices-deck__progress" aria-hidden="true">
                                <span class="voices-deck__progress-fill" data-voices-progress></span>
                            </div>
                            <div class="voices-deck__ticks" data-voices-ticks role="tablist" aria-label="Testimonials"></div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if ($profile->booking_enabled && $bookingUrl && $whatsappDigits)
            @php
                $eventTypes = ['Club', 'Wedding', 'Private party', 'Festival', 'Corporate', 'Other'];
            @endphp
            <section id="booking" class="section booking booking--transmission reveal">
                <header class="section-header transmission-header">
                    <div class="transmission-header__row">
                        <span class="section-index mono">{{ $sectionNum('booking') }}</span>
                        <span class="transmission-rx mono" aria-hidden="true">
                            <span class="transmission-rx__led"></span>
                            RX · LIVE
                        </span>
                    </div>
                    <h2 class="section-title">Transmission</h2>
                    <p class="section-sub">Open frequency · Direct line</p>
                </header>
                <div class="booking-panel transmission-panel">
                    <div class="transmission-panel__glow" aria-hidden="true"></div>
                    <div class="transmission-panel__scan" aria-hidden="true"></div>
                    <form id="booking-form" class="booking-form transmission-form" novalidate>
                        <div class="hp-field" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="form-grid">
                            <div class="field field--select">
                                <label for="event_type" class="field-label mono">Event type</label>
                                <div class="field-select-wrap">
                                    <select id="event_type" name="event_type" required>
                                        @foreach ($eventTypes as $type)
                                            <option value="{{ $type }}">{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="field field--wide field--date-picker">
                                <span class="field-label mono" id="booking-date-label">Preferred date</span>
                                <div
                                    class="booking-calendar booking-calendar--deck"
                                    id="booking-calendar"
                                    role="application"
                                    aria-labelledby="booking-date-label"
                                    data-blocked="{{ json_encode($blockedDates ?? []) }}"
                                >
                                    <div class="booking-calendar__hud mono">
                                        <span class="booking-calendar__channel">DATE SELECT · CH-07</span>
                                        <span class="booking-calendar__scanline" aria-hidden="true"></span>
                                        <span class="booking-calendar__open-count" data-cal-open-count></span>
                                    </div>
                                    <div class="booking-calendar__frame">
                                        <div class="booking-calendar__corners" aria-hidden="true"></div>
                                        <div class="booking-calendar__nav">
                                            <button type="button" class="booking-calendar__nav-btn" data-cal-prev aria-label="Previous month">
                                                <span class="mono">◀</span>
                                            </button>
                                            <div class="booking-calendar__title-wrap">
                                                <span class="booking-calendar__title-label mono">FREQUENCY MONTH</span>
                                                <span class="booking-calendar__title mono" data-cal-title></span>
                                            </div>
                                            <button type="button" class="booking-calendar__nav-btn" data-cal-next aria-label="Next month">
                                                <span class="mono">▶</span>
                                            </button>
                                        </div>
                                        <div class="booking-calendar__weekdays mono" aria-hidden="true">
                                            <span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span>
                                        </div>
                                        <div class="booking-calendar__days" data-cal-days></div>
                                        <div class="booking-calendar__meter" aria-hidden="true">
                                            <span class="booking-calendar__meter-fill" data-cal-meter></span>
                                        </div>
                                        <div class="booking-calendar__legend mono" aria-hidden="true">
                                            <span><i class="booking-calendar__dot booking-calendar__dot--open"></i> OPEN</span>
                                            <span><i class="booking-calendar__dot booking-calendar__dot--busy"></i> LOCKED</span>
                                            <span><i class="booking-calendar__dot booking-calendar__dot--pick"></i> SELECTED</span>
                                        </div>
                                    </div>
                                </div>
                                @if (!empty($suggestedDates))
                                    <div class="booking-suggestions" role="group" aria-label="Suggested open dates">
                                        <span class="booking-suggestions__label mono">Open soon</span>
                                        <div class="booking-suggestions__chips">
                                            @foreach ($suggestedDates as $date)
                                                <button type="button" class="booking-suggestions__chip mono" data-suggest-date="{{ $date }}">
                                                    {{ \App\Support\BookingAvailability::formatChipLabel($date) }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                <p id="booking-date-status" class="booking-date-status mono" role="status">
                                    Select an open date to continue.
                                </p>
                                <input type="hidden" id="event_date" name="event_date" value="" required>
                            </div>
                            <div class="field">
                                <label for="guest_name" class="field-label mono">Your name</label>
                                <input type="text" id="guest_name" name="guest_name" placeholder="Name" autocomplete="name" required>
                            </div>
                            <div class="field field--wide">
                                <label for="location" class="field-label mono">Location</label>
                                <input type="text" id="location" name="location" placeholder="City / venue" autocomplete="off" required>
                            </div>
                            <div class="field">
                                <label for="guests" class="field-label mono">Guests</label>
                                <input type="text" id="guests" name="guests" placeholder="~150" autocomplete="off" inputmode="numeric">
                            </div>
                            <div class="field">
                                <label for="budget" class="field-label mono">Budget <span class="field-optional">(optional)</span></label>
                                <input type="text" id="budget" name="budget" placeholder="e.g. €800" autocomplete="off">
                            </div>
                        </div>
                        <p id="booking-form-error" class="booking-form-error mono" role="alert" hidden></p>
                        <p class="booking-form-note mono">Unavailable dates cannot be selected. Sending opens WhatsApp — we confirm price and deposit there.</p>
                        <div class="booking-actions transmission-actions">
                            <button type="submit" class="btn btn-primary btn-pulse transmission-submit">
                                <span class="transmission-submit__icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.881 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                </span>
                                <span>{{ $profile->booking_cta_label }}</span>
                                <span class="btn-shine"></span>
                            </button>
                            <a href="{{ $bookingQuickUrl ?? $bookingUrl }}" class="btn btn-ghost" target="_blank" rel="noopener noreferrer">
                                Quick line
                            </a>
                        </div>
                    </form>
                    <aside class="transmission-console mono" aria-label="Booking channel status">
                        <div class="transmission-console__status">
                            <span class="transmission-console__led" aria-hidden="true"></span>
                            <span class="transmission-console__status-text">{{ $profile->bookingAvailabilityLabel() }}</span>
                        </div>
                        <ul class="transmission-console__list">
                            <li>Reply on WhatsApp</li>
                            <li>Edit the message before you send</li>
                            <li>No account required</li>
                        </ul>
                        <div class="transmission-console__vu" aria-hidden="true">
                            @for ($v = 0; $v < 16; $v++)
                                <span class="transmission-console__vu-bar" style="--vu-i: {{ $v }}"></span>
                            @endfor
                        </div>
                    </aside>
                </div>
            </section>
        @endif
    </main>

    <div id="gallery-lightbox" class="gallery-lightbox" hidden aria-hidden="true">
        <button type="button" class="gallery-lightbox__close mono" aria-label="Close">×</button>
        <figure class="gallery-lightbox__figure">
            <img class="gallery-lightbox__img" src="" alt="">
            <video class="gallery-lightbox__video" controls playsinline preload="metadata" hidden></video>
            <figcaption class="gallery-lightbox__caption mono"></figcaption>
        </figure>
    </div>
@endsection
