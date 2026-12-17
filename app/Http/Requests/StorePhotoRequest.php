<?php

namespace App\Http\Requests;

class StorePhotoRequest extends UpdatePhotoRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            ...parent::rules(),
        ];
    }
}
