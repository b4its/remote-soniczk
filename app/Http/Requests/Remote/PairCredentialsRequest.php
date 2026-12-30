<?php

declare(strict_types=1);

namespace App\Http\Requests\Remote;

use Illuminate\Foundation\Http\FormRequest;

class PairCredentialsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remote_code' => ['nullable', 'string', 'max:24'],
        ];
    }
}
