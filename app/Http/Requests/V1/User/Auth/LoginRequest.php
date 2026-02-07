<?php

namespace App\Http\Requests\V1\User\Auth;

use App\Rules\PhoneRule;
use App\Rules\PhoneUnique;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class LoginRequest extends FormRequest
{
    /**
     * Allow all users to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Define the validation rules for the registration form.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'phone'      => ['required', 'string', new PhoneRule ],
            'password'   => ['required']
        ];
    }
}
