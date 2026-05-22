<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
    </url>
    <url>
        <loc>{{ route('about') }}</loc>
    </url>
    <url>
        <loc>{{ route('services.index') }}</loc>
    </url>
    <url>
        <loc>{{ route('appointments.create') }}</loc>
    </url>
    <url>
        <loc>{{ route('contacts') }}</loc>
    </url>
    <url>
        <loc>{{ route('articles.index') }}</loc>
    </url>
    <url>
        <loc>{{ route('reviews.index') }}</loc>
    </url>
    @foreach ($services as $service)
        <url>
            <loc>{{ route('services.show', $service) }}</loc>
        </url>
    @endforeach
    @foreach ($articles as $article)
        <url>
            <loc>{{ route('articles.show', $article) }}</loc>
        </url>
    @endforeach
</urlset>
