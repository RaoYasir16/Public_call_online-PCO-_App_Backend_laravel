<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class FreelancerRequest extends FormRequest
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
        $validationRules = [
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'phone' => 'required|unique:users',
            'password' => 'required',
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg|max:1024|dimensions:ratio=1/1',
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
        ];

        if ($this->freelancer) {
            $validationRules['email'] = 'required|email|unique:users,email,' . $this->freelancer;
            $validationRules['phone'] = 'required|unique:users,phone,' . $this->freelancer;
            $validationRules['password'] = 'nullable';
            $validationRules['profile_picture'] = 'nullable|image|mimes:jpeg,png,jpg|max:1024|dimensions:ratio=1/1';
        }

        return $validationRules;
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'profile_picture.required' => 'Profile picture is required.',
            'profile_picture.image' => 'The profile picture must be an image file.',
            'profile_picture.mimes' => 'The profile picture must be a file of type: jpeg, png, jpg.',
            'profile_picture.max' => 'The profile picture may not be greater than 1MB (1024 KB).',
            'profile_picture.dimensions' => 'The profile picture must be a square image (1:1 aspect ratio). Please upload an image with equal width and height dimensions.',
            'name.required' => 'Name is required.',
            'name.string' => 'Name must be a valid text.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'phone.required' => 'Phone number is required.',
            'phone.unique' => 'This phone number is already registered.',
            'password.required' => 'Password is required.',
            'country_id.required' => 'Please select a country.',
            'country_id.exists' => 'The selected country is invalid.',
            'city_id.required' => 'Please select a city.',
            'city_id.exists' => 'The selected city is invalid.',
        ];
    }
}
