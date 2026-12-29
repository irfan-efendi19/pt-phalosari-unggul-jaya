<?php

namespace App\Http\Controllers;

use App\Services\MediaStorageService;
use Illuminate\Http\Request;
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

    public function __invoke(Request $request, string $path, MediaStorageService $storage): Response
    {
        $normalized = self::normalizePublicPath($path);
        if ($normalized === null) {
            abort(404);
        }

        return $storage->servePublic($request, $normalized);
    }

    public static function normalizePublicPath(string $path): ?string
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
}
