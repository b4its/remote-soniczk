<?php

declare(strict_types=1);

namespace App\Http\Requests\Remote;

use Illuminate\Foundation\Http\FormRequest;

class PairCodeRequest extends FormRequest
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
            'pairing_code' => ['required', 'string', 'min:6', 'max:64'],
            'remote_code' => ['nullable', 'string', 'max:24'],
        ];
    }
}
