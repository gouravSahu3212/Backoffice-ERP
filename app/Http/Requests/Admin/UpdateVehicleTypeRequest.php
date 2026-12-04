<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'max_pax' => ['nullable', 'integer', 'min:1', 'max:200'],
            'max_luggage' => ['nullable', 'integer', 'min:0', 'max:200'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'max_pax' => 'maximum passengers',
            'max_luggage' => 'maximum luggage',
        ];
    }
}
