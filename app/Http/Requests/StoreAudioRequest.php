<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAudioRequest extends FormRequest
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
        //    'uploadaudio' => 'required'
        ];
    }
    public function messages()
    {
        return [
            // 'audio.required' => 'Please upload an audio file.',
            // 'audio.mimes' => 'Only audio files of type mp3, wav, ogg, oga, aac, flac, m4a, wma, webm, amr, 3gp are allowed.',
        ];
    }
}
