@props(['type' => 'info', 'title' => null])

@php
$styles = match ($type) {
    'success' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
    'error', 'danger' => 'border-rose-200 bg-rose-50 text-rose-900',
    'warning' => 'border-amber-200 bg-amber-50 text-amber-900',
    default => 'border-sky-200 bg-sky-50 text-sky-900',
};
$icon = match ($type) {
    'success' => 'check-circle',
    'error', 'danger', 'warning' => 'alert-triangle',
    default => 'info',
};
@endphp

<div {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-xl border p-4 text-sm {$styles}"]) }} role="alert" data-toast>
    <x-icon :name="$icon" class="mt-0.5 h-5 w-5 shrink-0" />
    <div class="min-w-0 flex-1">
        @if ($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div class="leading-relaxed">{{ $slot }}</div>
    </div>
</div>
