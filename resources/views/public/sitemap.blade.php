{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc><changefreq>weekly</changefreq><priority>1.0</priority></url>
    <url><loc>{{ route('about') }}</loc><changefreq>monthly</changefreq><priority>0.8</priority></url>
    <url><loc>{{ route('products.index') }}</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>
    <url><loc>{{ route('certifications') }}</loc><changefreq>monthly</changefreq><priority>0.8</priority></url>
    <url><loc>{{ route('articles.index') }}</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>
    <url><loc>{{ route('careers.index') }}</loc><changefreq>weekly</changefreq><priority>0.7</priority></url>
    <url><loc>{{ route('contact') }}</loc><changefreq>monthly</changefreq><priority>0.9</priority></url>
    @foreach($categories as $category)
        <url><loc>{{ route('products.category', $category) }}</loc><lastmod>{{ $category->updated_at?->toAtomString() }}</lastmod><priority>0.8</priority></url>
    @endforeach
    @foreach($products as $product)
        <url><loc>{{ route('products.show', $product) }}</loc><lastmod>{{ $product->updated_at?->toAtomString() }}</lastmod><priority>0.8</priority></url>
    @endforeach
    @foreach($articleCategories as $articleCategory)
        <url><loc>{{ route('articles.category', $articleCategory) }}</loc><lastmod>{{ $articleCategory->updated_at?->toAtomString() }}</lastmod><priority>0.7</priority></url>
    @endforeach
    @foreach($articles as $article)
        <url><loc>{{ route('articles.show', $article) }}</loc><lastmod>{{ ($article->updated_at ?? $article->published_at)?->toAtomString() }}</lastmod><priority>0.7</priority></url>
    @endforeach
    @foreach($jobs as $job)
        <url><loc>{{ route('careers.show', $job) }}</loc><lastmod>{{ $job->updated_at?->toAtomString() }}</lastmod><priority>0.6</priority></url>
    @endforeach
</urlset>
