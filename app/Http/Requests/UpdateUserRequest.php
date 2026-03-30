<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
        $userId = $this->route('user'); // Assuming the route parameter is named 'user'
     
        $user=User::find($userId);
        return [
           'name' => ['required', 'regex:/^[A-Za-z\s]+$/'],
            'email'=>['required', 'email', Rule::unique('users')->ignore($userId)],
            'mobile_no'=>'required|digits:10',
           
            'profile_pic'=>$user ? 'sometimes|file|mimes:jpg,png,jpeg' : 'required|file|mimes:jpg,png,jpeg'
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
            'profile_pic.file'=>'Profile picture must be a file',
            'profile_pic.mimes'=>'Profile picture must be a jpg, png, or jpeg file'
        ];
    }
}
