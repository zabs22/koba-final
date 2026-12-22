{{-- Submit button with a saving state. The enclosing form needs x-data="{ saving: false }" @submit="saving = true". --}}
<button class="btn-primary" :disabled="saving">
    <span x-show="saving" x-cloak class="inline-flex"><x-dashboard.icon name="loader-circle" class="animate-spin" /></span>
    <span x-show="!saving" class="inline-flex"><x-dashboard.icon name="check" /></span>
    <span x-text="saving ? 'Saving…' : @js($label)">{{ $label }}</span>
</button>
