<?php

use App\Services\MediaDiskResolver;
use Illuminate\Support\Facades\Storage;

test('serves public media from allowed prefixes with etag and 304 support', function (): void {
    Storage::fake('public');

    $webpBytes = "RIFF\x12\x00\x00\x00WEBPVP8 ";
    Storage::disk('public')->put('products/sample.webp', $webpBytes);

    $response = $this->get('/storage/products/sample.webp');
    $response->assertOk()
        ->assertHeader('Content-Type', 'image/webp')
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    $etag = $response->headers->get('ETag');
    expect($etag)->not->toBeNull();

    $this->withHeader('If-None-Match', (string) $etag)
        ->get('/storage/products/sample.webp')
        ->assertStatus(304);

    Storage::disk('public')->put('certifications/documents/sertifikat.pdf', '%PDF-1.4 sample');
    $this->get('/storage/certifications/documents/sertifikat.pdf')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('X-Content-Type-Options', 'nosniff');
});

test('blocks private cvs prefix and path traversal from public media route', function (): void {
    Storage::fake('public');

    Storage::disk('public')->put('cvs/rahasia.pdf', '%PDF-1.4 secret');

    $this->get('/storage/cvs/rahasia.pdf')->assertNotFound();
    $this->get('/storage/products/../../.env')->assertNotFound();
    $this->get('/storage/unknown/file.webp')->assertNotFound();
});

test('media disk resolver falls back safely when s3 credentials are incomplete', function (): void {
    config()->set('image.disk', 's3');
    config()->set('filesystems.cv_disk', 's3');
    config()->set('filesystems.disks.s3.bucket', '');
    config()->set('filesystems.disks.s3.endpoint', '');

    expect(MediaDiskResolver::publicDisk())->toBe('public')
        ->and(MediaDiskResolver::cvDisk())->toBe('local');

    config()->set('filesystems.disks.s3.bucket', 'rpa-puj');
    config()->set('filesystems.disks.s3.endpoint', 'http://192.168.102.176:9000');

    expect(MediaDiskResolver::publicDisk())->toBe('s3')
        ->and(MediaDiskResolver::cvDisk())->toBe('s3')
        ->and(MediaDiskResolver::isS3('s3'))->toBeTrue();
});
