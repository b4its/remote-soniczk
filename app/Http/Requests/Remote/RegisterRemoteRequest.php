<?php

declare(strict_types=1);

namespace App\Http\Requests\Remote;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRemoteRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'pin' => ['required', 'digits:6'],
            'password' => ['nullable', 'string', 'min:8'],
            'remote_code' => ['nullable', 'string', 'max:24'],
            'fingerprint_credential_id' => ['nullable', 'string', 'max:1024'],
            'fingerprint_public_key' => ['nullable', 'string', 'max:4096'],
            'fingerprint_device_label' => ['nullable', 'string', 'max:80'],
        ];
    }
}
