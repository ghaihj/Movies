<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SeriesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required | string',
            'poster' => 'required | mimes:jpg,jpeg,png | max: 5048',
            'story' => 'required | string',
            'actors' => 'required | string',
            'trailer' => 'required | string',
            'season_number' => 'required | int',
            'date_production' => 'required | date',
        ];
    }
}
