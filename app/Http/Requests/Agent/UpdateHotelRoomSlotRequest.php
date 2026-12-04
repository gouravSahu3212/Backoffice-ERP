<?php

namespace App\Http\Requests\Agent;

use App\Models\HotelRoomSlot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHotelRoomSlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'available_qty' => ['required', 'integer', 'min:0'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'month' => ['nullable', 'string', 'in:January,February,March,April,May,June,July,August,September,October,November,December'],
            'season_type' => ['nullable', 'string', 'in:High,Low,Shoulder'],
            'meal_type' => ['nullable', 'string', Rule::in(HotelRoomSlot::MEAL_TYPES)],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
