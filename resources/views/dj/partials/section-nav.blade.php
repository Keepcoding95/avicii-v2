@php
    $navClass = $navClass ?? 'section-nav';
@endphp
<nav class="{{ $navClass }} mono" aria-label="Sections">
    @foreach ($navSections as $section)
        <a
            href="#{{ $section['id'] }}"
            class="nav-link @if($loop->first) is-active @endif"
            data-section="{{ $section['id'] }}"
        >
            <span class="nav-link__num">{{ $section['num'] }}</span>
            <span class="nav-link__label">{{ $section['label'] }}</span>
        </a>
    @endforeach
</nav>
