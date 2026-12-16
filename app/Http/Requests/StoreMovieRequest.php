<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMovieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],

            'actors' => ['required', 'array'],
            'actors.*' => ['required', 'string'],

            'genres' => ['required', 'array'],
            'genres.*' => ['required', 'string'],

            'score' => ['required', 'numeric', 'between:0,10'],
            'rating' => ['required', 'in:G,PG-13,R-18'],

            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],

            'status' => ['required', 'in:upcoming,showing,ended'],
            'trailer_url' => ['required', 'url:http,https', 'max:255'],
        ];
    }
}