<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attempt;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // GET /api/dashboard (Fase 5.8)
    public function index(Request $request)
    {
        // Proteksi tambahan: Pastikan hanya user ber-role teacher yang bisa melihat dashboard
        if ($request->user()->role !== 'teacher') {
            return response()->json(['message' => 'Unauthorized. Khusus Guru.'], 403);
        }

        // 1. Menghitung jumlah user yang bertindak sebagai murid (student)
        $totalStudents = User::where('role', 'student')->count();

        // 2. Menghitung total pengerjaan latihan pelafalan yang masuk
        $totalAttempts = Attempt::count();

        // 3. Menghitung rata-rata nilai seluruh attempt yang ada (dibulatkan)
        $averageScore = Attempt::avg('score') ?? 0;

        return response()->json([
            'students' => $totalStudents,
            'attempts' => $totalAttempts,
            'average_score' => round($averageScore, 1) // Contoh hasil: 81.5
        ]);
    }
}