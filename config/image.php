<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Image Processing Driver
    |--------------------------------------------------------------------------
    |
    | Supported: "auto", "imagick", "gd"
    | When set to "auto", Imagick is preferred if available with WebP support;
    | otherwise GD is used.
    |
    */

    'driver' => env('IMAGE_DRIVER', 'auto'),

    /*
    |--------------------------------------------------------------------------
    | Default Storage Disk
    |--------------------------------------------------------------------------
    |
    | The filesystem disk used to store optimized WebP images by default.
    |
    */

    'disk' => env('IMAGE_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | WebP Encoding Quality
    |--------------------------------------------------------------------------
    |
    | Default compression quality for converted WebP images (1-100).
    |
    */

    'webp_quality' => (int) env('IMAGE_WEBP_QUALITY', 80),

    /*
    |--------------------------------------------------------------------------
    | Maximum Image Width
    |--------------------------------------------------------------------------
    |
    | Images wider than this value (in pixels) are scaled down proportionally
    | without ever upscaling smaller images.
    |
    */

    'max_width' => (int) env('IMAGE_MAX_WIDTH', 1920),

    /*
    |--------------------------------------------------------------------------
    | Maximum Original Upload Size (KB)
    |--------------------------------------------------------------------------
    |
    | Maximum permitted size of the original uploaded image file in kilobytes.
    | Default: 10240 KB (10 MB).
    |
    */

    'max_upload_kb' => (int) env('IMAGE_MAX_UPLOAD_KB', 10240),

    /*
    |--------------------------------------------------------------------------
    | Allowed Image MIME Types
    |--------------------------------------------------------------------------
    |
    | Only these verified image MIME types are accepted for conversion.
    | SVG and video formats are intentionally excluded.
    |
    */

    'allowed_mimes' => [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/bmp',
        'image/x-bmp',
        'image/x-ms-bmp',
        'image/webp',
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed Image Extensions
    |--------------------------------------------------------------------------
    */

    'allowed_extensions' => [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'bmp',
        'webp',
    ],

];
