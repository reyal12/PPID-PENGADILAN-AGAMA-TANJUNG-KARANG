@props(['items' => []])

<nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-300">
    <a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a>
    @foreach ($items as $item)
        <x-icon name="chevron-right" class="h-3.5 w-3.5 text-slate-400" />
        @if (!empty($item['url']) && !$loop->last)
            <a href="{{ $item['url'] }}" class="transition hover:text-white">{{ $item['label'] }}</a>
        @else
            <span class="text-gold-400">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
