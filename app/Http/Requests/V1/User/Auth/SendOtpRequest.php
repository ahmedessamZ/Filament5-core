<?php

namespace App\Http\Requests\V1\User\Auth;

use App\Enum\OtpActions;
use App\Rules\PhoneExists;
use App\Rules\PhoneRule;
use App\Rules\PhoneUnique;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendOtpRequest extends FormRequest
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
        $phoneValidation = ["required", "string", new PhoneRule()];
        if($this->get("action") != OtpActions::CHANGE_PHONE->value) {
            $phoneValidation[] = new PhoneExists("users");
        }
        if($this->get("action") == OtpActions::CHANGE_PHONE->value) {
            $phoneValidation[] = new PhoneUnique("users",auth("api")->id());
        }
        return [
            "phone"     => $phoneValidation,
            "action"    => ["required", Rule::in([OtpActions::RESET_PASSWORD->value, OtpActions::CHANGE_PHONE->value, OtpActions::VERIFY_PHONE->value])]
        ];
    }
}
