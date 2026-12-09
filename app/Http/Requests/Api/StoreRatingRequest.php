<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class StoreRatingRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'ball' => ['required', 'integer', 'min:1', 'max:5'],
        ];
    }
}
