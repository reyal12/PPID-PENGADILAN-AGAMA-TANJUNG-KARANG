{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ url('/') }}</loc></url>
    <url><loc>{{ route('profile.section', 'profil-ppid') }}</loc></url>
    <url><loc>{{ route('profile.structure') }}</loc></url>
    <url><loc>{{ route('information.dip') }}</loc></url>
    <url><loc>{{ route('information.excluded') }}</loc></url>
    <url><loc>{{ route('regulations.index') }}</loc></url>
    <url><loc>{{ route('reports.index') }}</loc></url>
    <url><loc>{{ route('services.request.create') }}</loc></url>
    <url><loc>{{ route('services.track') }}</loc></url>
    <url><loc>{{ route('services.objection.create') }}</loc></url>
    <url><loc>{{ route('contact') }}</loc></url>
    @foreach ($documents as $doc)
        <url><loc>{{ route('documents.show', $doc->slug) }}</loc>@if ($doc->updated_at)<lastmod>{{ $doc->updated_at->toAtomString() }}</lastmod>@endif</url>
    @endforeach
    @foreach ($announcements as $ann)
        <url><loc>{{ route('announcements.show', $ann->slug) }}</loc>@if ($ann->updated_at)<lastmod>{{ $ann->updated_at->toAtomString() }}</lastmod>@endif</url>
    @endforeach
</urlset>
