<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates accessibility and security preferences on Screen 02.
 */
final class UpdatePreferencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'auth_method' => ['required', 'string', Rule::in(['fingerprint', 'gesture', 'clicker'])],
            'spatial_direction' => ['required', 'string', Rule::in(['left', 'center', 'right'])],
            'ble_fallback' => ['nullable', 'boolean'],
            'eyewear_volume' => ['required', 'integer', 'min:0', 'max:100'],
            'clicker_enabled' => ['nullable', 'boolean'],
            'clicker_volume' => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }
}
