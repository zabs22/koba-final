{{--
    Homepage: "From our kitchen", the second KOBA film: portrait on phones (koba-hero-2.mp4),
    a 16:9 cut on screens 900px and wider (koba-hero-2-wide.mp4).
    It plays only while on screen; pause button and reduced motion: components.js → initVideos().
--}}
@php
    $video = 'videos/web/koba-hero-2';
    $t = trans('koba.film');
@endphp

<section class="kitchen-film section" aria-labelledby="kitchen-film-title" data-chapter="{{ __('koba.chapters.kitchen') }}">
    <div class="wrap kitchen-film__inner">
        <div class="kitchen-film__copy">
            <p class="eyebrow" data-reveal>{{ $t['eyebrow'] }}</p>
            <h2 id="kitchen-film-title" class="display display--l" data-reveal style="--d: 1">{{ $t['title'] }} <em>{{ $t['title_em'] }}</em></h2>
            <p class="body-copy" data-reveal style="--d: 2">{{ $t['body'] }}</p>
            <a class="btn btn--sand" href="{{ route('qr-menu') }}" data-reveal style="--d: 3">{{ $t['cta'] }} <x-site.arrow /></a>
        </div>

        <figure class="kitchen-film__reel" data-reveal style="--d: 1">
            <video class="kitchen-film__video" id="kitchen-film" data-video data-video-lazy muted loop playsinline preload="none"
                   poster="{{ asset($video.'-poster.webp') }}" data-poster-wide="{{ asset($video.'-wide-poster.webp') }}" aria-hidden="true" tabindex="-1">
                <source src="{{ asset($video.'-wide.mp4') }}" type="video/mp4" media="(min-width: 900px)">
                <source src="{{ asset($video.'.mp4') }}" type="video/mp4">
            </video>
            <button type="button" class="hero__arrow hero__pause kitchen-film__pause" data-video-toggle aria-controls="kitchen-film"
                    data-label-pause="{{ $t['pause'] }}" data-label-play="{{ $t['play'] }}" aria-label="{{ $t['pause'] }}">
                <svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path class="i-pause" d="M7 5h3v14H7zM14 5h3v14h-3z" fill="currentColor"/><path class="i-play" d="M8 5l11 7-11 7z" fill="currentColor"/></svg>
            </button>
        </figure>
    </div>
</section>
