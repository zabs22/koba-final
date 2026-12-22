{{-- After a save or delete: the session message as a toast (resources/views/dashboard/partials/toasts.blade.php). --}}
@if (session('status') || session('error'))
    <div x-data x-init="$nextTick(() => $dispatch('toast', { type: @js(session('error') ? 'error' : 'success'), message: @js(session('error') ?? session('status')) }))" hidden></div>
@endif
