<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'separator' => ['nullable', 'in:-,_'],
            'keep_unicode' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Demo only: lets the form try the package's settings. A real app sets
     * them once in config/eloquent-slug.php.
     */
    public function slugConfig(): array
    {
        return [
            'eloquent-slug.separator' => $this->input('separator', '-'),
            'eloquent-slug.keep_unicode' => $this->boolean('keep_unicode'),
        ];
    }
}
