{{--
    Homepage hero: a KOBA kitchen film, muted and looping, filling the hero behind the words.
    Phones get the portrait original (koba-hero-1.mp4); screens 900px and wider get a 16:9 cut of
    it (koba-hero-1-wide.mp4, the middle band of the portrait frame). The full-size originals are
    in storage/app/media-originals.
    Playback (pause button, off-screen pause, reduced motion): resources/js/site/components.js → initVideos().
    The cake-photo slider this replaced is in git history.
--}}
@php
    $video = 'videos/web/koba-hero-1';
@endphp

<section class="hero hero--film" aria-labelledby="hero-title" data-hero>
    <div class="hero__copy">
        <p class="eyebrow" data-reveal style="--d: 1">{{ __('koba.hero.eyebrow') }}</p>

        <h1 id="hero-title" class="display hero__title" data-reveal="lines" style="--d: 2">
            <span class="line"><span style="--l: 0">{{ __('koba.hero.simple.0') }}</span></span>
            <span class="line"><span style="--l: 1"><em>{{ __('koba.hero.simple.1') }}</em></span></span>
        </h1>

        <p class="lede hero__lede" data-reveal style="--d: 5">{{ __('koba.hero.simple_sub') }}</p>

        <div class="btn-row" data-reveal style="--d: 6">
            <a class="btn btn--sand" href="{{ route('menu') }}">{{ __('koba.hero.cta_menu') }} <x-site.arrow /></a>
            <a class="btn btn--ghost" href="{{ route('qr-menu') }}">{{ __('koba.hero.cta_cake') }}</a>
        </div>
    </div>

    <div class="hero__stage">
        <div class="hero__reel">
            <video class="hero__video" id="hero-film" data-video autoplay muted loop playsinline preload="auto"
                   poster="{{ asset($video.'-poster.webp') }}" data-poster-wide="{{ asset($video.'-wide-poster.webp') }}" aria-hidden="true" tabindex="-1">
                <source src="{{ asset($video.'-wide.mp4') }}" type="video/mp4" media="(min-width: 900px)">
                <source src="{{ asset($video.'.mp4') }}" type="video/mp4">
            </video>
        </div>
    </div>

    <button type="button" class="hero__arrow hero__pause" data-video-toggle aria-controls="hero-film"
            data-label-pause="{{ __('koba.film.pause') }}" data-label-play="{{ __('koba.film.play') }}" aria-label="{{ __('koba.film.pause') }}">
        <svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path class="i-pause" d="M7 5h3v14H7zM14 5h3v14h-3z" fill="currentColor"/><path class="i-play" d="M8 5l11 7-11 7z" fill="currentColor"/></svg>
    </button>

    <a class="hero__scroll" href="#taste">
        <span>{{ __('koba.ui.scroll') }}</span>
        <i aria-hidden="true"></i>
    </a>
</section>
