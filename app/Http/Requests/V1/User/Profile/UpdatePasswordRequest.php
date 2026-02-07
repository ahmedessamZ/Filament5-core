<?php

namespace App\Http\Requests\V1\User\Profile;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'old_password' => ['required'],
            'password'     => ['required', Password::min(8)->letters()->mixedCase()->numbers()->symbols() ]
        ];
    }
}
