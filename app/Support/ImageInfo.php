<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Size, type and dimensions of an image, for the demo's before and after table.
 */
class ImageInfo
{
    public static function ofUpload(UploadedFile $file): array
    {
        [$width, $height] = getimagesize($file->getRealPath()) ?: [null, null];

        return ['size' => $file->getSize(), 'type' => $file->getMimeType(), 'width' => $width, 'height' => $height];
    }

    public static function ofStored(string $path): array
    {
        $disk = Storage::disk(config('eloquent-image.disk'));
        [$width, $height] = getimagesizefromstring($disk->get($path)) ?: [null, null];

        return ['size' => $disk->size($path), 'type' => $disk->mimeType($path), 'width' => $width, 'height' => $height];
    }
}
