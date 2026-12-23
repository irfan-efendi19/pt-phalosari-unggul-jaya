@props([
    'src',
    'alt',
    'class' => '',
    'pictureClass' => '',
    'lazy' => true,
])
@php
    $normalized = ltrim((string) $src, '/');
    $placeholder = \App\Models\ProductCategory::DEFAULT_IMAGE;

    if (\Illuminate\Support\Str::startsWith($normalized, ['http://', 'https://'])) {
        $fallbackUrl = $normalized;
        $webpUrl = null;
    } elseif (\Illuminate\Support\Str::startsWith($normalized, 'images/')) {
        if (! file_exists(public_path($normalized))) {
            $normalized = $placeholder;
        }

        $fallbackUrl = asset($normalized);
        $webpCandidate = preg_replace('/\.(jpe?g|png)$/i', '.webp', $normalized);
        $webpUrl = $webpCandidate && file_exists(public_path($webpCandidate)) ? asset($webpCandidate) : null;
    } else {
        $storagePath = \Illuminate\Support\Str::startsWith($normalized, 'storage/')
            ? \Illuminate\Support\Str::after($normalized, 'storage/')
            : $normalized;

        $fallbackUrl = file_exists(public_path('storage/'.$storagePath))
            ? asset('storage/'.$storagePath)
            : \App\Models\ProductCategory::defaultImageUrl();
        $webpUrl = null;
    }
@endphp
<picture class="{{ $pictureClass }}">
    @if($webpUrl)
        <source srcset="{{ $webpUrl }}" type="image/webp">
    @endif
    <img src="{{ $fallbackUrl }}"
         alt="{{ $alt }}"
         @if($lazy) loading="lazy" decoding="async" @endif
         {{ $attributes->merge(['class' => $class]) }}>
</picture>
