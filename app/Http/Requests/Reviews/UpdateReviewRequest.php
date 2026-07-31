<?php

declare(strict_types=1);

namespace App\Http\Requests\Reviews;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'rating'          => ['required', 'integer', 'min:1', 'max:5'],
            'title'           => ['required', 'string', 'min:3', 'max:150'],
            'comment'         => ['required', 'string', 'min:20', 'max:1500'],
            'images'          => ['nullable', 'array', 'max:5'],
            'images.*'        => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'delete_images'   => ['nullable', 'array'],
            'delete_images.*' => ['integer', 'exists:review_images,id'],
        ];
    }
}
