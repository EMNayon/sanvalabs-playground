<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePhotoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'photo' => ['required', 'image', 'max:20480'],
            'format' => ['nullable', 'in:webp,jpg,png,original'],
            'quality' => ['nullable', 'in:60,80,90'],
            'max_width' => ['nullable', 'in:800,1600,2400'],
        ];
    }

    /**
     * Demo only: lets the form compare the package's settings. A real app
     * sets them once in config/eloquent-image.php.
     */
    public function imageConfig(): array
    {
        $format = $this->input('format', 'webp');
        $size = (int) $this->input('max_width', 1600);

        return [
            'eloquent-image.format' => $format === 'original' ? null : $format,
            'eloquent-image.quality' => (int) $this->input('quality', 80),
            'eloquent-image.max_width' => $size,
            'eloquent-image.max_height' => $size,
        ];
    }
}
