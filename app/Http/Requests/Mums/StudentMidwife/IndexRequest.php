<?php

namespace App\Http\Requests\Mums\StudentMidwife;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @method \Illuminate\Contracts\Auth\Authenticatable|null user(string $guard = null)
 * @method \Illuminate\Support\Stringable string(string $key, mixed $default = null)
 * @method mixed input(string $key = null, mixed $default = null)
 *
 * @mixin \Illuminate\Http\Request
 */
class IndexRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'filter.search' => 'nullable|email',
        ];
    }
}
