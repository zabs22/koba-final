@extends('layouts.admin')

@section('title', 'Menu QR codes')

@section('content')
<x-dashboard.page-header eyebrow="QR menu" title="QR codes" description="Print them for the tables. Each opens a menu page, not a copy of the menu, so it stays valid however often items, prices or categories change." />

@include('admin.digital-menu.partials.tabs')

<h2 class="mb-1 font-display text-[17px] font-semibold text-ink">General code</h2>
<p class="mb-4 max-w-2xl text-[13px] text-ink-soft">For anywhere that isn't one branch: the website, flyers, social media. Guests choose their location first, then see its menu.</p>

<div class="grid max-w-5xl gap-5 lg:grid-cols-[minmax(0,360px)_1fr]" data-qr-card>
    <x-dashboard.card>
        <div class="pt-4">
            <div class="mx-auto aspect-square w-full max-w-72 rounded-xl bg-white p-3 ring-1 ring-line" data-qr>{!! $svg !!}</div>
            <p class="mt-4 text-center text-xs text-ink-faint">Scan with a phone camera to test it.</p>
        </div>
    </x-dashboard.card>

    <div class="space-y-5">
        <x-dashboard.card title="Location picker link" subtitle="The address inside the general code">
            <div class="flex gap-2" x-data="{ copied: false }">
                <input class="field font-mono text-[13px]" value="{{ $url }}" readonly aria-label="Menu URL" @focus="$el.select()">
                <button type="button" class="btn-secondary shrink-0" @click="navigator.clipboard.writeText(@js($url)).then(() => { copied = true; setTimeout(() => copied = false, 1800) })">
                    <x-dashboard.icon name="copy" /> <span x-text="copied ? 'Copied' : 'Copy'">Copy</span>
                </button>
                <a href="{{ $url }}" target="_blank" rel="noopener" class="btn-secondary shrink-0" aria-label="Open the menu"><x-dashboard.icon name="external-link" /></a>
            </div>
            @if ($isLocal)
                <div class="mt-3 flex gap-2 rounded-lg bg-warning-soft px-3 py-2.5 text-[13px] text-warning" role="note">
                    <x-dashboard.icon name="triangle-alert" class="mt-0.5" />
                    <p>This address points at this computer, so phones won't open it. Download the code for printing from the live website's dashboard, where it will hold the real address.</p>
                </div>
            @endif
        </x-dashboard.card>

        <x-dashboard.card title="Download" subtitle="SVG stays sharp at any size (best for print shops); PNG suits documents and messages.">
            <div class="flex flex-wrap gap-2" x-data="qrPng(@js($filename))">
                <button type="button" class="btn-primary" @click="download()" :disabled="busy">
                    <span x-show="busy" x-cloak class="inline-flex"><x-dashboard.icon name="loader-circle" class="animate-spin" /></span>
                    <span x-show="!busy" class="inline-flex"><x-dashboard.icon name="download" /></span>
                    PNG (2048 px)
                </button>
                <a href="{{ route('admin.digital-menu.qr.svg') }}" class="btn-secondary" download><x-dashboard.icon name="download" /> SVG</a>
                <a href="{{ route('admin.digital-menu.qr.print') }}" target="_blank" rel="noopener" class="btn-secondary"><x-dashboard.icon name="printer" /> Printable card</a>
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Good to know">
            <ul class="list-disc space-y-1.5 pl-5 text-[13px] text-ink-soft">
                <li>A code holds only an address, never a single item, so changes you make to a menu show up for guests immediately.</li>
                <li>On a branch's tables, use that branch's code below: guests skip choosing a location.</li>
                <li>Print it at least 3 cm wide, on a light background.</li>
                <li>Keep the menu address the same when the site moves to a new server, or printed codes will stop working.</li>
            </ul>
        </x-dashboard.card>
    </div>
</div>

<h2 class="mb-1 mt-10 font-display text-[17px] font-semibold text-ink">Branch codes</h2>
<p class="mb-4 max-w-2xl text-[13px] text-ink-soft">For each branch's tables. Scanning opens that branch's menu directly, with its own dishes and prices. Choose what each branch serves in <a href="{{ route('admin.digital-menu.branches.index') }}" class="font-medium text-ink underline">Branch menus</a>.</p>

@if ($branches->isEmpty())
    <x-dashboard.card class="max-w-5xl">
        <x-dashboard.empty-state icon="store" title="No branches yet" body="Branch codes appear here once you add a branch in Branches." />
    </x-dashboard.card>
@else
    <ul class="grid max-w-5xl gap-4 md:grid-cols-2">
        @foreach ($branches as $key => $b)
            <li id="qr-{{ $key }}" class="card scroll-mt-24 p-5" data-qr-card>
                <div class="flex gap-4">
                    <div class="size-32 shrink-0 rounded-lg bg-white p-1.5 ring-1 ring-line" data-qr>{!! $b['svg'] !!}</div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-display text-[15px] font-semibold text-ink">{{ $b['short'] }}</h3>
                            @if ($b['status'] !== 'open')<x-dashboard.status :value="$b['status']" />@endif
                        </div>
                        <p class="truncate text-xs text-ink-faint">{{ $b['area'] }}</p>
                        <div class="mt-3 flex gap-1.5" x-data="{ copied: false }">
                            <input class="field h-8 min-w-0 font-mono text-[12px]" value="{{ $b['url'] }}" readonly aria-label="{{ $b['short'] }} menu URL" @focus="$el.select()">
                            <button type="button" class="btn-icon btn-sm shrink-0" :aria-label="copied ? 'Copied' : 'Copy link'" @click="navigator.clipboard.writeText(@js($b['url'])).then(() => { copied = true; setTimeout(() => copied = false, 1800) })">
                                <span x-show="!copied" class="inline-flex"><x-dashboard.icon name="copy" /></span>
                                <span x-show="copied" x-cloak class="inline-flex"><x-dashboard.icon name="check" /></span>
                            </button>
                            <a href="{{ $b['url'] }}" target="_blank" rel="noopener" class="btn-icon btn-sm shrink-0" aria-label="Open the {{ $b['short'] }} menu"><x-dashboard.icon name="external-link" /></a>
                        </div>
                        @if ($b['status'] === 'closed')
                            <p class="mt-2 text-xs text-ink-faint">Closed: the code opens the location picker until it reopens.</p>
                        @endif
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2 border-t border-line pt-4" x-data="qrPng(@js($b['filename']))">
                    <button type="button" class="btn-secondary btn-sm" @click="download()" :disabled="busy">
                        <span x-show="busy" x-cloak class="inline-flex"><x-dashboard.icon name="loader-circle" class="animate-spin" /></span>
                        <span x-show="!busy" class="inline-flex"><x-dashboard.icon name="download" /></span>
                        PNG
                    </button>
                    <a href="{{ route('admin.digital-menu.qr.svg', ['branch' => $key]) }}" class="btn-secondary btn-sm" download><x-dashboard.icon name="download" /> SVG</a>
                    <a href="{{ route('admin.digital-menu.qr.print', ['branch' => $key]) }}" target="_blank" rel="noopener" class="btn-secondary btn-sm"><x-dashboard.icon name="printer" /> Printable card</a>
                </div>
            </li>
        @endforeach
    </ul>
@endif

<script>
    // PNG made in the browser from the SVG on the page (no image extension needed on the server).
    document.addEventListener('alpine:init', () => {
        Alpine.data('qrPng', (filename) => ({
            busy: false,
            async download() {
                this.busy = true;
                try {
                    const svg = this.$root.closest('[data-qr-card]').querySelector('[data-qr] svg').cloneNode(true);
                    const size = 2048, margin = 96;
                    svg.setAttribute('width', size - margin * 2);
                    svg.setAttribute('height', size - margin * 2);
                    const url = URL.createObjectURL(new Blob([new XMLSerializer().serializeToString(svg)], { type: 'image/svg+xml' }));
                    const img = new Image();
                    await new Promise((resolve, reject) => { img.onload = resolve; img.onerror = reject; img.src = url; });
                    const canvas = Object.assign(document.createElement('canvas'), { width: size, height: size });
                    const ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#fff';
                    ctx.fillRect(0, 0, size, size);
                    ctx.imageSmoothingEnabled = false;
                    ctx.drawImage(img, margin, margin, size - margin * 2, size - margin * 2);
                    URL.revokeObjectURL(url);
                    const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
                    const link = Object.assign(document.createElement('a'), { href: URL.createObjectURL(blob), download: filename + '.png' });
                    link.click();
                    setTimeout(() => URL.revokeObjectURL(link.href), 1000);
                } catch (e) {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: 'The PNG could not be made in this browser.', detail: 'Download the SVG instead.' } }));
                } finally {
                    this.busy = false;
                }
            },
        }));
    });
</script>
@endsection
