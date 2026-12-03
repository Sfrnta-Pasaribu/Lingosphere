<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    /**
     * Menampilkan halaman latihan berdasarkan unit yang dipilih.
     */
    public function show($language, $unitId)
    {
        // Pastikan unitnya ada di database
        $unit = Unit::findOrFail($unitId);

        // 1. Ambil semua soal yang sesuai dengan unit_id
        $questions = Question::where('unit_id', $unitId)->get();

        // Jika soal tidak ditemukan di database
        if ($questions->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Maaf, soal untuk ' . $unit->title . ' belum tersedia.');
        }

        // 2. Tampilkan view halaman latihan interaktif
        return view('lesson.show', compact('questions', 'language', 'unitId', 'unit'));
    }

    /**
     * Memeriksa jawaban yang dikirimkan oleh pengguna via AJAX.
     */
    public function checkAnswer(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'answer' => 'required|string',
        ]);

        $questionId = $request->input('question_id');
        $userAnswer = trim($request->input('answer'));

        $question = Question::find($questionId);

        if (!$question) {
            return response()->json([
                'correct' => false,
                'message' => 'Soal tidak ditemukan.'
            ], 404);
        }

        $isCorrect = (strcasecmp($userAnswer, trim($question->correct_answer)) === 0);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $earnedXp = 0;

        if ($isCorrect) {
            $earnedXp = 10;
            $user->xp += $earnedXp;
            $user->save();
        }

        return response()->json([
            'correct' => $isCorrect,
            'correct_answer' => $question->correct_answer,
            'new_xp' => $user->fresh()->xp,
            'message' => $isCorrect ? 'Jawaban Kamu Benar! 🎉' : 'Jawaban Kurang Tepat.'
        ]);
    }
}