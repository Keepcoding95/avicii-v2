<nav class="mobile-nav mono" aria-label="Mobile sections">
    @foreach ($navSections as $section)
        <a
            href="#{{ $section['id'] }}"
            class="mobile-nav__link @if($loop->first) is-active @endif"
            data-section="{{ $section['id'] }}"
        >
            <span class="mobile-nav__num">{{ $section['num'] }}</span>
            <span class="mobile-nav__label">{{ $section['label'] }}</span>
        </a>
    @endforeach
</nav>
