<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovieRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required | string',
            'poster' => 'required | mimes:jpg,jpeg,png | max: 5048',
            'video' => 'required | mimes:mp4,mkv,mov,avi,wmv',
            'story' => 'required | string',
            'actors' => 'required | string',
            'trailer' => 'required | string',
            'season_number' => 'required | int',
            'date_production' => 'required | date',
        ];
    }
}
