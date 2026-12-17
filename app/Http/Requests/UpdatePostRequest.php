<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'regenerate_on_update' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Demo only, see StorePostRequest::slugConfig().
     */
    public function slugConfig(): array
    {
        return [
            'eloquent-slug.regenerate_on_update' => $this->boolean('regenerate_on_update'),
        ];
    }
}
