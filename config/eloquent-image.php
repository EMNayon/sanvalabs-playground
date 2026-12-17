<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Storage disk
    |--------------------------------------------------------------------------
    |
    | Any disk from config/filesystems.php: "public", "s3", ...
    | For "public", run `php artisan storage:link` once.
    |
    */

    'disk' => 'public',

    /*
    |--------------------------------------------------------------------------
    | Image driver
    |--------------------------------------------------------------------------
    |
    | "gd" works almost everywhere. "imagick" needs the Imagick extension.
    |
    */

    'driver' => 'gd',

    /*
    |--------------------------------------------------------------------------
    | Size
    |--------------------------------------------------------------------------
    |
    | Larger images are scaled down to fit, keeping their shape.
    | Smaller images are never scaled up. Use null for no limit.
    |
    */

    'max_width' => 1600,

    'max_height' => 1600,

    /*
    |--------------------------------------------------------------------------
    | Format
    |--------------------------------------------------------------------------
    |
    | "webp", "jpg" or "png". null keeps the uploaded format.
    | Quality (1-100) applies to webp and jpg.
    |
    */

    'format' => 'webp',

    'quality' => 80,

    /*
    |--------------------------------------------------------------------------
    | Placeholder
    |--------------------------------------------------------------------------
    |
    | URL returned by image_url when a model has no image, e.g.
    | '/images/placeholder.png'. null returns null.
    |
    */

    'placeholder' => '/images/placeholder.svg',

];
