@props([
    'src',
    'alt',
    'class' => '',
    'pictureClass' => '',
    'lazy' => true,
])
@php
    $normalized = ltrim((string) $src, '/');
    if (\Illuminate\Support\Str::startsWith($normalized, ['http://', 'https://'])) {
        $fallbackUrl = $normalized;
        $webpUrl = null;
    } elseif (\Illuminate\Support\Str::startsWith($normalized, 'images/')) {
        $fallbackUrl = asset($normalized);
        $webpCandidate = preg_replace('/\.(jpe?g|png)$/i', '.webp', $normalized);
        $webpUrl = $webpCandidate && file_exists(public_path($webpCandidate)) ? asset($webpCandidate) : null;
    } else {
        $fallbackUrl = asset('storage/' . $normalized);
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
