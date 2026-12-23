@props(['products', 'idPrefix' => 'dish-', 'reveal' => false, 'category' => null])

<ul class="list-reset menu-products">
    @foreach ($products as $product)
        @php
            // Kind, composition and brand line for this item, when the kitchen has given one.
            $note = trans('koba.menu_notes.'.$product['slug']);
            $note = is_array($note) ? $note : [];
            $title = $product['name'];
            // From a branch's printed menu: its own category, description, dietary marks and cafés.
            $printed = ! empty($product['printed']);
            $line = $printed ? $product['line'] : ($note['line'] ?? $product['line'] ?? null);
            $kind = $printed ? $product['kind'] : ($note['kind'] ?? $product['name']);
            // Printed dishes without a photograph get a compact text card instead of an empty panel.
            $textOnly = $printed && empty($product['image']);
        @endphp
        <li @class(['menu-product', 'menu-product--text' => $textOnly, 'menu-product--printed' => $printed]) id="{{ $idPrefix }}{{ $product['slug'] }}" data-menu-item data-name="{{ $title }} {{ $product['name'] }}"
            @if ($reveal) data-reveal style="--d: {{ $loop->index % 3 }}" @endif>
            @if ($textOnly)
            @elseif (!empty($product['image']))
                <div class="menu-product__media">
                    <x-site.img :src="$product['image']" sizes="(min-width: 1000px) 30vw, (min-width: 600px) 45vw, 92vw" />
                    <span class="menu-product__shade" aria-hidden="true"></span>
                </div>
            @else
                {{-- No photograph yet: a green panel with the section's icon. --}}
                <div class="menu-product__media menu-product__media--empty" aria-hidden="true">
                    <x-site.menu-icon :name="$category" class="menu-product__icon" />
                </div>
            @endif
            @if ($kind)
            <p class="menu-product__kind">
                {{ $kind }}
            </p>
            @endif
            <div class="menu-product__details">
                <h3 class="menu-product__name">
                    @if (!empty($product['href']))
                        <a class="menu-product__link" href="{{ $product['href'] }}">{{ $title }}</a>
                    @else
                        {{ $title }}
                    @endif
                </h3>
                @if (isset($product['price'])) <p class="menu-product__price">{{ $product['price'] }}</p> @endif
            </div>
            @if (! $printed && !empty($note['notes']))
                <ul class="list-reset menu-product__notes" aria-label="Composition">
                    @foreach ($note['notes'] as $part)<li>{{ $part }}</li>@endforeach
                </ul>
            @endif
            @if ($line) <p @class(['menu-product__description', 'menu-product__description--full' => $printed])>{{ $line }}</p> @endif
            @if (!empty($product['marks']))
                <ul class="list-reset menu-product__marks" aria-label="Dietary">
                    @foreach ($product['marks'] as $mark)<li class="menu-mark menu-mark--{{ \Illuminate\Support\Str::slug($mark) }}">{{ $mark }}</li>@endforeach
                </ul>
            @endif
            @if (!empty($product['where'])) <p class="menu-product__where">{{ $product['where'] }}</p> @endif
            @if (($product['vegan'] ?? false) === true) <span class="menu-product__vegan">Vegan</span> @endif
            {{-- Was "Add to cart": guests now order at the café, so this opens the QR menu. --}}
            <a class="menu-product__add btn btn--ghost" href="{{ route('qr-menu') }}"
               aria-label="{{ __('koba.cart.view_menu') }}: {{ $title }}">
                <span class="menu-product__add-label">{{ __('koba.cart.view_menu') }}</span>
                {{-- A little cake box whose lid tips open --}}
                <svg class="menu-product__box" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round">
                    <path class="menu-product__box-lid" d="M3 7.5h18v3H3Zm9 0v3m-2.5-3C8 5.5 9 4 12 7.5c3-3.5 4-2 2.5 0"/>
                    <path d="M4.5 10.5h15v10h-15ZM12 10.5v10"/>
                </svg>
            </a>
        </li>
    @endforeach
    {{-- Anything passed in (e.g. a link to the full menu) takes the next place in the grid. --}}
    @if ($slot->isNotEmpty())
        <li class="menu-products__after">{{ $slot }}</li>
    @endif
</ul>
