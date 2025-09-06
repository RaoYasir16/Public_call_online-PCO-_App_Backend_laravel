<?php

namespace App\Http\Requests\Admin\SystemSetting;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class NotificationSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::guard('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'firebase_config_file' => 'nullable|file|mimes:json|max:2048',
            'firebase_status' => 'nullable|in:on,off',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'firebase_config_file.file' => 'The Firebase configuration must be a file.',
            'firebase_config_file.mimes' => 'The Firebase configuration must be a JSON file.',
            'firebase_config_file.max' => 'The Firebase configuration file may not be greater than 2MB.',
            'firebase_status.in' => 'The Firebase status must be either on or off.',
        ];
    }
}
