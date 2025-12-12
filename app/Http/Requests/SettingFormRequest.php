<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingFormRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'linkedin' => ['nullable'] ,
            'facebook' => ['nullable'] ,
            'phone' => ['nullable'] ,
            'instagram' => ['nullable'] ,
            'address1' => ['nullable'] ,
            'address2' => ['nullable'] ,
            'email1' => ['nullable'] ,
            'email2' => ['nullable'] ,
            'phone_admin1' => ['nullable'] ,
            'phone_admin2' => ['nullable'] ,
        ];
    }
}
