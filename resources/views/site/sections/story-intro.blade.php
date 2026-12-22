{{-- Our Story, told quietly: one line that inks in word by word as you read down the page, with
     small photographs set into it, then four facts that open onto a photograph. Each fact carries a
     small live picture in Addis Ababa time: the years since we opened, the bakery's day on a 24-hour
     dial, the coffee's way from farm to cup, and which cafés are open now.
     Above the line: the sun (or moon) over Addis right now, and a turning seal holding the picture
     that belongs to this hour; that picture's word is underlined in the line. Key phrases in the
     paragraph are swept with a highlighter.
     Behaviour: resources/js/site/home.js → initStory, initLiveStory --}}
@php
    $copy = trans('koba.story_intro');
    // Each word (or [image-key]) becomes one step of the reading.
    $tokens = collect(preg_split('/\s+/u', trim($copy['statement'])))->map(function ($token) {
        if (preg_match('/^\[([a-z0-9-]+)\]$/', $token, $m)) return ['image' => $m[1]];
        $em = str_starts_with($token, '*');
        return ['word' => trim($token, '*'), 'em' => $em];
    });

    // Live details, worked out here so they are right before any script runs.
    $now = now('Africa/Addis_Ababa');
    $hour = $now->hour + $now->minute / 60;
    $founded = (int) (collect($copy['facts'])->firstWhere('live', 'years')['count'] ?? 2020);
    $moment = collect($copy['moments'])->filter(fn ($line, $from) => $from <= $now->hour)->last();
    $clock = fn (int $h) => ((($h + 11) % 12) + 1).':00 '.($h >= 12 && $h < 24 ? 'PM' : 'AM');

    $cafes = collect(trans('koba.locations.branches'))->values()->map(fn ($b) => ['short' => $b['short'], 'coords' => $b['coords'], 'open' => $b['open']]);
    $hoursOn = fn ($cafe, $day) => $cafe['open'][$day->isWeekend() ? 'weekend' : 'weekday'];
    $isOpen = fn ($cafe) => $hour >= $hoursOn($cafe, $now)[0] && $hour < $hoursOn($cafe, $now)[1];
    $open = $cafes->filter($isOpen)->count();
    $nextOpen = $hour < $cafes->min(fn ($c) => $hoursOn($c, $now)[0]) ? $cafes->min(fn ($c) => $hoursOn($c, $now)[0]) : $cafes->min(fn ($c) => $hoursOn($c, $now->addDay())[0]);
    $openText = $open
        ? str_replace([':open', ':total'], [$open, $cafes->count()], $copy['open'])
        : str_replace(':time', $clock($nextOpen), $copy['none_open']);

    // The cafés on a small map, true to scale (km), north up, centred in a 120 × 64 box.
    $lat0 = $cafes->max('coords.0');
    $lng0 = $cafes->min('coords.1');
    $km = fn ($c) => [($c[1] - $lng0) * 109.9, ($lat0 - $c[0]) * 110.6];
    $extent = $cafes->map(fn ($c) => $km($c['coords']));
    $scale = min(84 / max(0.1, $extent->max(0)), 48 / max(0.1, $extent->max(1)));
    $spots = $cafes->map(fn ($c) => [round(60 + ($km($c['coords'])[0] - $extent->max(0) / 2) * $scale, 1), round(32 + ($km($c['coords'])[1] - $extent->max(1) / 2) * $scale, 1)]);
    // Each name goes on the side away from its closest neighbour, so close cafés (Atlas, Peacock) don't collide.
    $labelLeft = $spots->map(fn ($p, $i) => $p[0] < $spots->except($i)->sortBy(fn ($q) => hypot($q[0] - $p[0], $q[1] - $p[1]))->first()[0]);

    // The picture for this hour: its word gets underlined and it fills the seal.
    $spotFor = fn (int $h) => collect($copy['spotlight'])->filter(fn ($key, $from) => $from <= $h)->last() ?? collect($copy['spotlight'])->last();
    $spot = $spotFor($now->hour);
    $spotWords = [];
    foreach ($tokens as $i => $token) {
        if (isset($token['image'], $tokens[$i + 1]['word'])) $spotWords[$token['image']] = ['at' => $i + 1, 'word' => trim($tokens[$i + 1]['word'], ',.;:')];
    }

    // The sun over Addis: close to the equator, so it rises and sets at about the same time all year.
    $sky = ['rise' => 6.25, 'set' => 18.6];
    $daylight = $hour >= $sky['rise'] && $hour < $sky['set'];
    $sun = $daylight
        ? ($hour - $sky['rise']) / ($sky['set'] - $sky['rise'])
        : fmod($hour - $sky['set'] + 24, 24) / (24 - $sky['set'] + $sky['rise']);

    // Key phrases in the paragraph get a highlighter, one after another.
    $mark = 0;
    $lede = preg_replace_callback('/==(.+?)==/u', function ($m) use (&$mark) {
        return '<mark class="story-intro__mark" style="--m: '.$mark++.'">'.$m[1].'</mark>';
    }, e($copy['lede']));

    $live = [
        'founded' => $founded,
        'sky' => $sky,
        'spotlight' => $copy['spotlight'],
        'spotWords' => collect($spotWords)->map(fn ($w) => $w['word']),
        'moments' => $copy['moments'],
        'cafes' => $cafes->map(fn ($c) => $c['open'])->all(),
        'text' => array_intersect_key($copy, array_flip(['now', 'years', 'moment', 'open', 'none_open'])),
    ];
@endphp

<section class="story-intro" id="intro" aria-labelledby="story-intro-title" data-story data-chapter="{{ __('koba.chapters.story') }}" data-live='@json($live)'>
    <x-site.leaf class="story-intro__leaf" aria-hidden="true" />

    <div class="wrap">
        <header class="story-intro__label" data-reveal>
            <h2 id="story-intro-title" class="eyebrow">{{ $copy['eyebrow'] }}</h2>
            <span class="story-intro__est">{{ $copy['founded'] }}</span>
            <span class="story-intro__now">
                {{-- The sun (or moon) on its way across the sky over Addis. --}}
                <svg class="story-intro__sky {{ $daylight ? '' : 'is-night' }}" viewBox="0 0 30 17" aria-hidden="true" data-live-sky style="--sun: {{ round($sun, 4) }}">
                    <path class="story-intro__sky-arc" d="M3 14a12 12 0 0 1 24 0" />
                    <path class="story-intro__sky-line" d="M1 14h28" />
                    <g class="story-intro__sky-body"><circle cx="3" cy="14" r="2.6" /></g>
                </svg>
                <span data-live-now>{{ str_replace(':time', $now->format('H:i'), $copy['now']) }}</span>
            </span>
            @unless (request()->routeIs('our-story'))
                <a class="link story-intro__cta" href="{{ route('our-story') }}">{{ $copy['cta'] }} <x-site.arrow /></a>
            @endunless
        </header>

        {{-- A slowly turning seal, holding the picture that belongs to this hour. --}}
        <figure class="story-intro__seal" data-reveal>
            <span class="story-intro__seal-disc" aria-hidden="true">
                <svg class="story-intro__seal-ring" viewBox="0 0 200 200">
                    <defs><path id="story-seal-path" d="M100 100m-82 0a82 82 0 1 1 164 0a82 82 0 1 1-164 0" /></defs>
                    <text><textPath href="#story-seal-path" textLength="512" lengthAdjust="spacing">{{ $copy['seal'] }}</textPath></text>
                </svg>
                <span class="story-intro__seal-photo">
                    @foreach (array_keys($spotWords) as $key)
                        <x-site.img :src="$key" sizes="200px" alt="" data-spot="{{ $key }}" @class(['is-spot' => $key === $spot]) />
                    @endforeach
                </span>
            </span>
            <figcaption class="story-intro__spot"><span>{{ $copy['spot_now'] }}</span> <b data-live-spot>{{ $spotWords[$spot]['word'] ?? '' }}</b></figcaption>
        </figure>

        <p class="story-intro__statement" data-story-statement style="--n: {{ $tokens->count() }}">
            @foreach ($tokens as $i => $token)
                @if (isset($token['image']))
                    <span @class(['story-intro__pic', 'is-spot' => $token['image'] === $spot]) data-spot="{{ $token['image'] }}" style="--i: {{ $i }}" aria-hidden="true"><x-site.img :src="$token['image']" sizes="320px" alt="" /></span>
                @else
                    @php $spotKey = collect($spotWords)->search(fn ($w) => $w['at'] === $i); @endphp
                    <span @class(['story-intro__w', 'is-em' => $token['em'], 'is-spot' => $spotKey && $spotKey === $spot]) @if ($spotKey) data-spot="{{ $spotKey }}" @endif style="--i: {{ $i }}">{{ $token['word'] }}</span>
                @endif
            @endforeach
        </p>

        <p class="story-intro__lede" data-reveal>{!! $lede !!}</p>

        <dl class="story-intro__facts" aria-label="{{ $copy['facts_label'] }}">
            @foreach ($copy['facts'] as $i => $fact)
                <div class="story-intro__fact" tabindex="0" data-reveal style="--d: {{ $i + 1 }}">
                    <x-site.img :src="$fact['image']" sizes="(min-width: 900px) 30vw, 92vw" alt="" aria-hidden="true" />
                    <dt @isset($fact['count']) data-count="{{ $fact['count'] }}" data-count-from="{{ $fact['from'] }}" data-count-suffix="{{ $fact['suffix'] ?? '' }}" @endisset>{{ $fact['value'] }}</dt>
                    <dd>{{ $fact['label'] }}</dd>
                    @isset($fact['body']) <dd class="story-intro__body">{{ $fact['body'] }}</dd> @endisset

                    @switch($fact['live'] ?? null)
                        @case('years')
                            <dd class="story-intro__live">
                                <span class="story-intro__years" aria-hidden="true">
                                    @for ($y = $founded; $y <= $now->year; $y++)
                                        <i style="--k: {{ $y - $founded }}" title="{{ $y }}"></i>
                                    @endfor
                                </span>
                                <span>{{ str_replace(':years', $now->year - $founded, $copy['years']) }}</span>
                            </dd>
                            @break

                        @case('clock')
                            <dd class="story-intro__live">
                                <svg class="story-intro__dial" viewBox="0 0 48 48" aria-hidden="true" data-live-dial style="--day: {{ round($hour / 24, 4) }}">
                                    <circle class="story-intro__dial-track" cx="24" cy="24" r="19" />
                                    <circle class="story-intro__dial-arc" cx="24" cy="24" r="19" pathLength="100" />
                                    <path class="story-intro__dial-ticks" d="M24 2.5v4M45.5 24h-4M24 45.5v-4M2.5 24h4" />
                                    <g class="story-intro__dial-hand"><path d="M24 24V10" /><circle cx="24" cy="24" r="2.4" /></g>
                                </svg>
                                <span><b data-live-clock>{{ $now->format('H:i') }}</b> <span data-live-moment>{{ str_replace(':moment', $moment, $copy['moment']) }}</span></span>
                            </dd>
                            @break

                        @case('journey')
                            <dd class="story-intro__live">
                                <ol class="story-intro__journey">
                                    @foreach ($copy['journey'] as $step)
                                        <li>{{ $step }}</li>
                                    @endforeach
                                </ol>
                            </dd>
                            @break

                        @case('cafes')
                            <dd class="story-intro__live story-intro__live--cafes">
                                <svg class="story-intro__map" viewBox="0 0 120 64" aria-hidden="true">
                                    @foreach ($cafes as $c => $cafe)
                                        @php [$x, $y] = $spots[$c]; @endphp
                                        <g class="story-intro__pin {{ $isOpen($cafe) ? 'is-open' : '' }}" data-live-cafe="{{ $c }}" transform="translate({{ $x }} {{ $y }})">
                                            <circle class="story-intro__pin-halo" r="5.5" />
                                            <circle class="story-intro__pin-dot" r="2.3" />
                                            <text x="{{ $labelLeft[$c] ? -5 : 5 }}" y="1.6" text-anchor="{{ $labelLeft[$c] ? 'end' : 'start' }}">{{ $cafe['short'] }}</text>
                                        </g>
                                    @endforeach
                                </svg>
                                <span><span data-live-open>{{ $openText }}</span> · <a class="story-intro__near" href="{{ route('locator') }}">{{ $copy['nearest'] }} <span aria-hidden="true">→</span></a></span>
                            </dd>
                            @break
                    @endswitch
                </div>
            @endforeach
        </dl>
    </div>
</section>
