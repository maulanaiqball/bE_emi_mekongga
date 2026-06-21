<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttemptRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Pastikan hanya user dengan role 'student' yang bisa mengirim hasil latihan
        return $this->user() && $this->user()->role === 'student';
    }

    public function rules(): array
    {
        return [
            'lesson_id' => 'required|exists:lessons,id',
            'score' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string',
            'audio_record' => 'nullable|string', // Menyimpan path/nama file rekaman murid jika diperlukan
            
            // Validasi untuk detail fonem (Array)
            'phonemes' => 'required|array|min:1',
            'phonemes.*.phoneme' => 'required|string|max:10',
            'phonemes.*.score' => 'required|integer|min:0|max:100',
        ];
    }
}