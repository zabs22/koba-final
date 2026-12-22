{{-- Printable table card for the QR menu: logo, name (and branch, for a branch code), "Scan to view our menu", the code and the address. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>QR table card · {{ $settings->restaurant_name }}{{ $branch ? ' · '.$branch['short'] : '' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400..600&family=Montserrat:wght@500..800&display=swap">
    <style>
        :root { --green: #062e22; --sand: #e6be7e; --cream: #fff5e6; }
        * { box-sizing: border-box; }
        html, body { margin: 0; }
        body { min-height: 100vh; display: grid; place-items: center; gap: 24px; padding: 32px 16px; background: #e9e4da; font-family: Figtree, system-ui, sans-serif; color: var(--green); }
        .toolbar { display: flex; gap: 8px; }
        .toolbar button, .toolbar a { font: 600 14px/1 Figtree, sans-serif; padding: 11px 18px; border-radius: 8px; border: 1px solid rgba(6, 46, 34, 0.3); background: #fff; color: var(--green); cursor: pointer; text-decoration: none; }
        .toolbar button { background: var(--green); color: var(--cream); border-color: var(--green); }

        .card { width: 148mm; min-height: 210mm; padding: 16mm 14mm 12mm; display: flex; flex-direction: column; align-items: center; text-align: center; background: var(--cream); border-radius: 4mm; box-shadow: 0 20px 50px rgba(6, 46, 34, 0.18); position: relative; overflow: hidden; }
        .card::before { content: ""; position: absolute; inset: 0 0 auto; height: 7mm; background: var(--green); }
        .brand { margin-top: 4mm; height: 22mm; display: grid; place-items: center; }
        .brand img { max-height: 22mm; max-width: 60mm; object-fit: contain; }
        .brand .logo { width: 62mm; height: auto; }
        .name { margin: 5mm 0 0; font: 600 13pt/1.3 Montserrat, sans-serif; letter-spacing: 0.02em; }
        .name .branch { display: block; margin-top: 1.5mm; font-weight: 800; font-size: 16pt; letter-spacing: 0; }
        .eyebrow { margin: 10mm 0 0; font: 700 9pt/1 Montserrat, sans-serif; letter-spacing: 0.28em; text-transform: uppercase; color: #7a4e22; }
        h1 { margin: 3mm 0 0; font: 800 26pt/1.05 Montserrat, sans-serif; letter-spacing: -0.01em; }
        .qr { margin-top: 8mm; width: 78mm; aspect-ratio: 1; padding: 4mm; background: #fff; border-radius: 3mm; border: 0.6mm solid var(--green); }
        .qr svg { display: block; }
        .hint { margin: 6mm 0 0; font-size: 10.5pt; line-height: 1.45; color: rgba(6, 46, 34, 0.72); max-width: 100mm; }
        .url { margin-top: auto; padding-top: 6mm; font-size: 8.5pt; color: rgba(6, 46, 34, 0.55); word-break: break-all; }

        .logo { --mark: var(--sand); --glyph: #fff; --word: #0a3d2d; overflow: visible; }
        .logo__mark { fill: var(--mark); } .logo__glyph { stroke: var(--glyph); } .logo__word { stroke: var(--word); } .logo__tag { fill: var(--word); font-family: Montserrat, sans-serif; }

        @page { size: A5; margin: 0; }
        @media print {
            body { background: none; padding: 0; display: block; min-height: 0; }
            .toolbar { display: none; }
            .card { width: 148mm; height: 210mm; border-radius: 0; box-shadow: none; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" onclick="window.print()">Print</button>
        <a href="{{ route('admin.digital-menu.qr') }}">Back</a>
    </div>

    <main class="card">
        <div class="brand">
            @if ($settings->logoUrl())
                <img src="{{ $settings->logoUrl() }}" alt="{{ $settings->restaurant_name }}">
            @else
                <x-site.logo :title="$settings->restaurant_name" />
            @endif
        </div>
        <p class="name">{{ $settings->restaurant_name }}@if ($branch)<span class="branch">{{ $branch['short'] }}</span>@endif</p>

        <p class="eyebrow">Digital menu</p>
        <h1>Scan to view<br>our menu</h1>

        <div class="qr">{!! $svg !!}</div>

        <p class="hint">Point your phone's camera at the code. {{ $branch ? 'This location\'s menu and prices open in your browser.' : 'Choose your location, and its menu and prices open in your browser.' }}</p>
        <p class="url">{{ $url }}</p>
    </main>
</body>
</html>
