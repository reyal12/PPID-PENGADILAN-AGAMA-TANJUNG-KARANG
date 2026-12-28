@props(['status'])

@php
    $label = is_object($status) && method_exists($status, 'label')
        ? $status->label()
        : ucfirst(str_replace('_', ' ', (string) $status));

    $badgeClass = is_object($status) && method_exists($status, 'badgeClass')
        ? $status->badgeClass()
        : match ((string) $status) {
            'published', 'selesai', 'active' => 'badge-success',
            'draft', 'verifikasi' => 'badge-warning',
            'ditolak', 'archived', 'inactive' => 'badge-danger',
            'diproses' => 'badge-primary',
            'menunggu_kelengkapan' => 'badge-amber',
            default => 'badge-info',
        };
@endphp

<span {{ $attributes->merge(['class' => "badge-base {$badgeClass}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80"></span>
    {{ $label }}
</span>
