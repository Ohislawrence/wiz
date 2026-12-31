<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    @foreach($staticPages as $page)
    <url>
        <loc>{{ $page['loc'] }}</loc>
        <lastmod>{{ now()->toDateString() }}</lastmod>
        <changefreq>{{ $page['changefreq'] }}</changefreq>
        <priority>{{ $page['priority'] }}</priority>
        <xhtml:link rel="alternate" hreflang="en" href="{{ $page['loc'] }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ $page['loc'] }}" />
    </url>
    @endforeach

    @foreach($blogs as $blog)
    <url>
        <loc>{{ route('frontpages.blogs.show', $blog->slug) }}</loc>
        <lastmod>{{ $blog->updated_at->tz('UTC')->toDateString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('frontpages.blogs.show', $blog->slug) }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('frontpages.blogs.show', $blog->slug) }}" />
    </url>
    @endforeach

    @foreach($programs as $program)
    <url>
        <loc>{{ route('frontpages.programs.show', $program->slug) }}</loc>
        <lastmod>{{ $program->updated_at->tz('UTC')->toDateString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('frontpages.programs.show', $program->slug) }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('frontpages.programs.show', $program->slug) }}" />
    </url>
    @endforeach

    @foreach($products as $product)
    <url>
        <loc>{{ route('frontpages.products.show', $product->slug) }}</loc>
        <lastmod>{{ $product->updated_at->tz('UTC')->toDateString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('frontpages.products.show', $product->slug) }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('frontpages.products.show', $product->slug) }}" />
    </url>
    @endforeach

    @foreach($events as $event)
    <url>
        <loc>{{ route('frontpages.events.show', $event->slug) }}</loc>
        <lastmod>{{ $event->updated_at->tz('UTC')->toDateString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('frontpages.events.show', $event->slug) }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('frontpages.events.show', $event->slug) }}" />
    </url>
    @endforeach
</urlset>
