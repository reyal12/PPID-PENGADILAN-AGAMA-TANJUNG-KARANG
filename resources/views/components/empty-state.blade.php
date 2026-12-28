@props(['icon' => 'file-text', 'title' => 'Belum ada data', 'description' => 'Data yang Anda cari belum tersedia saat ini.'])

<div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-surface-50 px-6 py-12 text-center">
    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-royal-100 text-royal-600">
        <x-icon :name="$icon" class="h-6 w-6" />
    </div>
    <h3 class="text-base font-semibold text-navy-900">{{ $title }}</h3>
    <p class="mt-1 max-w-md text-sm text-slate-500">{{ $description }}</p>
    @if ($slot->isNotEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
