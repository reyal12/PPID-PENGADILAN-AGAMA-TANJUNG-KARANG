@props(['title', 'subtitle' => null, 'eyebrow' => null, 'breadcrumbs' => []])

<section class="day-breadcrumbs">
    <div class="day-container">
        @if (count($breadcrumbs))
            <nav aria-label="Breadcrumb" class="mb-2 flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-600">
                <a href="{{ route('home') }}" class="text-[#0F5C3A] hover:underline">Beranda</a>
                @foreach ($breadcrumbs as $item)
                    <span class="text-slate-400">/</span>
                    @if (!empty($item['url']) && !$loop->last)
                        <a href="{{ $item['url'] }}" class="text-[#0F5C3A] hover:underline">{{ $item['label'] }}</a>
                    @else
                        <span class="text-[#141B17]">{{ $item['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <h1>{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1.5 max-w-3xl text-sm text-slate-600">{{ $subtitle }}</p>
        @endif
    </div>
</section>
