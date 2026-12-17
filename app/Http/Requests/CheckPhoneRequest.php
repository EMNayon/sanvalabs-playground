<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Sanvalabs\BdPhone\Rules\ValidBdPhone;

class CheckPhoneRequest extends FormRequest
{
    /**
     * Messages come from the package's lang files, so set the language first.
     */
    protected function prepareForValidation(): void
    {
        app()->setLocale($this->input('lang') === 'bn' ? 'bn' : 'en');
    }

    public function rules(): array
    {
        return [
            'phone' => ['required', new ValidBdPhone($this->allowedOperators())],
        ];
    }

    public function attributes(): array
    {
        return ['phone' => app()->getLocale() === 'bn' ? 'মোবাইল নম্বর' : 'mobile number'];
    }

    /**
     * Checked operators, limited to names that exist in the package config.
     *
     * @return string[]
     */
    public function allowedOperators(): array
    {
        return array_values(array_intersect(
            (array) $this->input('operators', []),
            config('bd-phone.operators'),
        ));
    }
}
