<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Pastikan hanya user dengan role 'teacher' yang bisa melakukan request ini
        return $this->user() && $this->user()->role === 'teacher';
    }

    public function rules(): array
    {
        return [
            'word' => 'required|string|max:255',
            'meaning' => 'required|string|max:255',
            'text_reference' => 'required|string',
            'audio_reference' => 'required|file|mimes:mp3,wav,m4a|max:5000', // Batasi maksimal 5MB
            'difficulty' => 'required|in:easy,medium,hard',
        ];
    }
}
