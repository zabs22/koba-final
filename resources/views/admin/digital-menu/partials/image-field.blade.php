{{--
    Image upload with a live preview.
    @include(..., ['name' => 'image', 'label' => 'Photo', 'current' => $url, 'remove' => 'remove_image', 'box' => 'aspect-[4/3] w-40', 'help' => '...'])
--}}
@php
    $box ??= 'aspect-[4/3] w-40';
    $help ??= 'JPG, PNG or WebP, up to 5 MB.';
    $remove ??= null;
    $fit ??= 'object-cover';
@endphp
<div x-data="{ preview: @js($current), original: @js($current), removed: false, fileName: '', tooBig: false }">
    <span class="label" id="{{ $name }}-label">{{ $label }}</span>
    <div class="flex flex-wrap items-start gap-4">
        <div class="relative shrink-0 overflow-hidden rounded-lg border border-line bg-subtle {{ $box }}">
            <img x-show="preview && !removed" x-cloak :src="preview" class="size-full {{ $fit }}" alt="">
            <div x-show="!preview || removed" class="grid size-full place-items-center text-ink-faint" @if ($current) x-cloak @endif>
                <x-dashboard.icon name="image" class="size-6" />
            </div>
        </div>
        <div class="min-w-0 flex-1 space-y-2">
            <label class="btn-secondary btn-sm cursor-pointer focus-within:ring-2 focus-within:ring-accent/30">
                <x-dashboard.icon name="image" />
                <span x-text="preview && !removed ? 'Replace image' : 'Choose image'">{{ $current ? 'Replace image' : 'Choose image' }}</span>
                <input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="sr-only" aria-labelledby="{{ $name }}-label"
                       @change="
                           const file = $event.target.files[0];
                           tooBig = !!file && file.size > 5 * 1024 * 1024;
                           if (tooBig) { $event.target.value = ''; fileName = ''; preview = original; return; }
                           if (file) { preview = URL.createObjectURL(file); fileName = file.name; removed = false; }
                       ">
            </label>
            <p class="text-xs text-ink-faint" x-text="fileName ? 'Selected: ' + fileName : @js($help)">{{ $help }}</p>
            <p class="text-xs text-danger" x-show="tooBig" x-cloak>That image is larger than 5 MB. Please choose a smaller one.</p>
            @if ($current && $remove)
                <label class="flex items-center gap-2 text-xs text-ink-soft">
                    <input type="checkbox" name="{{ $remove }}" value="1" x-model="removed" class="rounded border-line-strong text-accent focus:ring-accent/30">
                    Remove the current image
                </label>
            @endif
            @error($name)<p class="text-xs text-danger">{{ $message }}</p>@enderror
        </div>
    </div>
</div>
