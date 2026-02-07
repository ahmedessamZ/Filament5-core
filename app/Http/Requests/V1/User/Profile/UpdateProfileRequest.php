<?php

namespace App\Http\Requests\V1\User\Profile;

use App\Rules\PhoneRule;
use App\Rules\PhoneUnique;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $phoneRules = [];
        if (!$this->user('api')->is_completed) {
            $phoneRules = ['required', new PhoneRule, new PhoneUnique('users',auth('api')->id())];
        }
        return [
            'first_name' => ['nullable', 'string', 'min:2', 'max:50'],
            'last_name' => ['nullable', 'string', 'min:2', 'max:50'],
            'phone' => $phoneRules,
            'image' => ['nullable', 'ends_with:jpg,jpeg,png,webp'],
        ];
    }
}
