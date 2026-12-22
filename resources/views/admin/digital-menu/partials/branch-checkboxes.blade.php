{{--
    "Branches" checkboxes for the item and category forms (Concerns\AssignsBranches reads them).
    $model: the MenuItem or MenuCategory. $hint: the card's subtitle.
    New records start ticked for every branch. Prices and availability per branch: QR menu → Branch menus.
--}}
@php
    $allBranches = app(\App\Support\DigitalMenu\MenuBranches::class)->all();
    $assigned = old('branches_sent')
        ? (array) old('branches', [])
        : ($model->exists ? $model->branchLinks()->pluck('branch_key')->all() : $allBranches->keys()->all());
@endphp
<x-dashboard.card title="Branches" :subtitle="$hint">
    <input type="hidden" name="branches_sent" value="1">
    <div x-data="{ set(on) { this.$root.querySelectorAll('input[name=\'branches[]\']').forEach((box) => box.checked = on) } }">
        @if ($allBranches->isEmpty())
            <p class="text-[13px] text-ink-faint">No branches yet. Add one in Branches first.</p>
        @else
            <ul class="space-y-2.5">
                @foreach ($allBranches as $key => $b)
                    <li>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="branches[]" value="{{ $key }}" class="rounded border-line-strong text-accent focus:ring-accent/30" @checked(in_array($key, $assigned, true))>
                            <span class="min-w-0 flex-1">
                                <span class="block text-[13.5px] font-medium text-ink">{{ $b['short'] }}</span>
                                @if ($b['area'])<span class="block truncate text-xs text-ink-faint">{{ $b['area'] }}</span>@endif
                            </span>
                            @if ($b['status'] !== 'open')<x-dashboard.status :value="$b['status']" />@endif
                        </label>
                    </li>
                @endforeach
            </ul>
            <div class="mt-3 flex gap-1 border-t border-line pt-3">
                <button type="button" class="btn-ghost btn-sm" @click="set(true)">All</button>
                <button type="button" class="btn-ghost btn-sm" @click="set(false)">None</button>
            </div>
        @endif
        @error('branches')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
        @error('branches.*')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
</x-dashboard.card>
