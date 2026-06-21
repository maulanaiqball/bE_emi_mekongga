<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Http\Requests\StoreLessonRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    // 1. GET /api/lessons (List semua materi)
    public function index()
    {
        $lessons = Lesson::latest()->get()->map(function ($lesson) {
            // Mengubah path storage menjadi Full URL yang bisa di-play oleh Android
            $lesson->audio_url = $lesson->audio_reference 
                ? asset('storage/' . $lesson->audio_reference) 
                : null;
            return $lesson;
        });

        return response()->json($lessons);
    }

    // 2. POST /api/lessons (Tambah materi + Upload Audio)
    public function store(StoreLessonRequest $request)
    {
        $validated = $request->validated();

        // Proses upload audio ke storage/app/public/lessons
        if ($request->hasFile('audio_reference')) {
            $path = $request->file('audio_reference')->store('lessons', 'public');
            $validated['audio_reference'] = $path;
        }

        // Ambil ID guru yang sedang login
        $validated['created_by'] = $request->user()->id;

        $lesson = Lesson::create($validated);

        return response()->json([
            'message' => 'Materi berhasil ditambahkan',
            'data' => $lesson
        ], 201);
    }

    // 3. GET /api/lessons/{id} (Detail Materi)
    public function show($id)
    {
        $lesson = Lesson::findOrFail($id);
        $lesson->audio_url = $lesson->audio_reference 
            ? asset('storage/' . $lesson->audio_reference) 
            : null;

        return response()->json($lesson);
    }

    // 4. PUT /api/lessons/{id} (Edit Materi)
    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);

        // Proteksi: Hanya guru pembuatnya yang bisa edit
        if ($request->user()->id !== $lesson->created_by) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'word' => 'sometimes|string|max:255',
            'meaning' => 'sometimes|string|max:255',
            'text_reference' => 'sometimes|string',
            'difficulty' => 'sometimes|in:easy,medium,hard',
        ]);

        $lesson->update($validated);

        return response()->json([
            'message' => 'Materi berhasil diperbarui',
            'data' => $lesson
        ]);
    }

    // 5. DELETE /api/lessons/{id} (Hapus Materi)
    public function destroy(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);

        if ($request->user()->id !== $lesson->created_by) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Hapus file audio fisik dari storage jika ada
        if ($lesson->audio_reference) {
            Storage::disk('public')->delete($lesson->audio_reference);
        }

        $lesson->delete();

        return response()->json([
            'message' => 'Materi berhasil dihapus'
        ]);
    }
}