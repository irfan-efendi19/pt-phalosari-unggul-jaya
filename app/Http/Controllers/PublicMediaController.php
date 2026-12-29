<?php

namespace App\Http\Controllers;

use App\Services\MediaDiskResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PublicMediaController extends Controller
{
    /**
     * Hanya direktori media publik yang boleh dilayani melalui /storage/{path}.
     * Prefix privat seperti "cvs" otomatis ditolak (404).
     *
     * @var array<int, string>
     */
    private const ALLOWED_PREFIXES = [
        'categories',
        'products',
        'certifications',
        'catalogs',
        'articles',
    ];

    public function __invoke(Request $request, string $path): Response
    {
        $normalized = $this->normalizePublicPath($path);
        if ($normalized === null) {
            abort(404);
        }

        $storage = Storage::disk(MediaDiskResolver::publicDisk());
        if (! $storage->exists($normalized)) {
            abort(404);
        }

        $bytes = $storage->get($normalized);
        if (! is_string($bytes)) {
            abort(404);
        }

        $etag = '"'.sha1($bytes).'"';
        $ifNoneMatch = trim((string) $request->header('If-None-Match', ''));

        if ($ifNoneMatch === $etag || $ifNoneMatch === 'W/'.$etag) {
            return response('', 304, [
                'ETag' => $etag,
                'Cache-Control' => 'public, max-age=604800',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return response($bytes, 200, [
            'Content-Type' => $this->mimeTypeForPath($normalized),
            'Content-Length' => (string) strlen($bytes),
            'ETag' => $etag,
            'Cache-Control' => 'public, max-age=604800',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function normalizePublicPath(string $path): ?string
    {
        if (
            $path === ''
            || str_contains($path, "\0")
            || str_starts_with($path, '/')
            || str_starts_with($path, '\\')
            || str_contains($path, '\\')
            || preg_match('/[\x00-\x1F\x7F]/', $path) === 1
        ) {
            return null;
        }

        if (preg_match('/^[A-Za-z0-9_\/.\-]+$/', $path) !== 1) {
            return null;
        }

        $segments = explode('/', $path);
        if (count($segments) < 2) {
            return null;
        }

        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                return null;
            }
        }

        if (! in_array($segments[0], self::ALLOWED_PREFIXES, true)) {
            return null;
        }

        return implode('/', $segments);
    }

    private function mimeTypeForPath(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'webp' => 'image/webp',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }
}
