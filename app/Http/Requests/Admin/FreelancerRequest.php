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
}
