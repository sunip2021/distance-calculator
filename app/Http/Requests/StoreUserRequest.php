<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
        return [
           'name' => ['required', 'regex:/^[A-Za-z\s]+$/'],
            'email'=>'required|email|unique:users,email',
            'mobile_no'=>'required|digits:10',
            'password'=>'required|min:8|regex:/[a-z]/|regex:/[A-Z]/|regex:/[0-9]/|regex:/[@$!%*?&]/|confirmed',
            'profile_pic'=>'file|mimes:jpg,png,jpeg'
        ];
    }
    public function messages(): array
    {
        return [
            'name.required'=>'Name is required',
            'name.regex'=>'Name can only contain letters and spaces',
            'email.required'=>'Email is required',
            'email.email'=>'Email must be a valid email address',
            'email.unique'=>'Email already exists',
            'mobile_no.required'=>'Mobile number is required',
            'mobile_no.digits'=>'Mobile number must be 10 digits',
            'password.required'=>'Password is required',
            'password.min'=>'Password must be at least 8 characters',
            'password.regex'=>'Password must contain at least one uppercase letter, one lowercase letter, one digit, and one special character',
            'password.confirmed'=>'Password confirmation does not match',
            'profile_pic.file'=>'Profile picture must be a file',
            'profile_pic.mimes'=>'Profile picture must be a jpg, png, or jpeg file'
        ];
    }
}
