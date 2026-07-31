<?php

declare(strict_types=1);

namespace App\Http\Requests\Reviews;

use App\Enums\ReportReason;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ReportReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'reason'  => ['required', new Enum(ReportReason::class)],
            'details' => ['nullable', 'string', 'max:500'],
        ];
    }
}
