<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Http\Requests\StoreAttemptRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttemptController extends Controller
{
    // 1. POST /api/attempts (Fase 5.6 - Menyimpan Hasil AI)
    public function store(StoreAttemptRequest $request)
    {
        $validated = $request->validated();
        
        // Menggunakan DB Transaction agar jika salah satu detail fonem gagal disimpan, 
        // data keseluruhan dibatalkan (menghindari data corrupt)
        $attempt = DB::transaction(function () use ($validated, $request) {
            
            // Simpan ke tabel attempts
            $attempt = Attempt::create([
                'student_id' => $request->user()->id,
                'lesson_id' => $validated['lesson_id'],
                'score' => $validated['score'],
                'feedback' => $validated['feedback'] ?? null,
                'audio_record' => $validated['audio_record'] ?? null,
            ]);

            // Simpan ke tabel attempt_details (Fonem)
            foreach ($validated['phonemes'] as $phonemeData) {
                $attempt->details()->create([
                    'phoneme' => $phonemeData['phoneme'],
                    'score' => $phonemeData['score'],
                ]);
            }

            return $attempt;
        });

        return response()->json([
            'message' => 'Hasil latihan berhasil disimpan',
            'attempt_id' => $attempt->id
        ], 201);
    }

    // 2. GET /api/history (Fase 5.7 - Semua Riwayat Belajar Murid)
    public function index(Request $request)
    {
        $history = Attempt::where('student_id', $request->user()->id)
            ->with(['lesson:id,word,meaning']) // Load data kata yang dipelajari
            ->latest()
            ->get();

        return response()->json($history);
    }

    // 3. GET /api/history/{lesson_id} (Fase 5.7 - Riwayat Per Kata)
    public function showPerLesson(Request $request, $lesson_id)
    {
        $history = Attempt::where('student_id', $request->user()->id)
            ->where('lesson_id', $lesson_id)
            ->select('id', 'score', 'feedback', 'created_at')
            ->with('details:id,attempt_id,phoneme,score') // Sertakan nilai fonemnya jika ingin dianalisis di Android
            ->oldest() // Diurutkan dari yang terlama ke terbaru untuk melihat progress peningkatan skor
            ->get();

        return response()->json($history);
    }
}