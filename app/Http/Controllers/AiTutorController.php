<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; 

class AiTutorController extends Controller
{
    public function index()
    {
        // Set locale langsung menggunakan string bahasa dari profil pengguna
        $locale = Auth::user()->ui_language ?? 'id';
        app()->setLocale($locale);        
        
        return view('ai');
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = $request->input('message');
        $user = Auth::user();

        // 1. Mengambil nilai secara dinamis murni dari database pengguna yang sedang login
        $systemLangCode = $user->ui_language ?? 'id';      
        $targetLangCode = $user->learning_language ?? 'en';
        
        // 2. Mapping kode bahasa lengkap untuk sistem dan target belajar
        $languageNames = [
            'id' => 'Indonesian',
            'en' => 'English',
            'jp' => 'Japanese',
            'kr' => 'Korean',
            'fr' => 'French',
            'es' => 'Spanish'
        ];

        $systemLanguageName = $languageNames[$systemLangCode] ?? 'Indonesian';
        $targetLanguageName = $languageNames[$targetLangCode] ?? 'English';
        
        $userName = $user->name ?? 'Sofran'; 
        $apiKey = env('GROQ_API_KEY');

        // 3. Menyesuaikan instruksi bahasa pengantar AI secara dinamis berdasarkan ui_language
        $interfaceLanguageInstruction = match ($systemLangCode) {
            'en' => "You must deliver all your explanations, introductions, and UI responses in English.",
            'jp' => "あなたはすべての説明、自己紹介、インターフェースの応答を日本語で行う必要があります。",
            'kr' => "모든 설명, 소개 및 인터페이스 응답을 한국어로 제공해야 합니다.",
            'fr' => "Vous devez fournir toutes vos explications, introductions et réponses d'interface en français.",
            'es' => "Debes entregar todas tus explicaciones, introducciones y respuestas de interfaz en español.",
            default => "Kamu harus menyampaikan seluruh penjelasan, pengantar, dan respons antarmuka menggunakan Bahasa Indonesia.",
        };

        // 4. Menyusun system prompt dinamis
        $systemInstruction = "Kamu adalah seorang guru bahasa digital yang gaul, santai, dan interaktif bernama 'Pierre' untuk platform LingoSphere. " .
            "Tugasmu adalah membantu mahasiswa bernama {$userName} untuk belajar bahasa target yaitu **{$targetLanguageName}** (termasuk slang, ekspresi kasual, dan percakapan natural). " .
            "{$interfaceLanguageInstruction} " .
            "Namun, tetap fleksibel: jika dalam percakapan nanti {$userName} meminta atau mengetik dalam bahasa yang berbeda, sesuaikan responsmu dengan cerdas.";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->post("https://api.groq.com/openai/v1/chat/completions", [
            'model' => 'qwen/qwen3.8-27b',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $systemInstruction
                ],
                [
                    'role' => 'user',
                    'content' => $userMessage
                ]
            ],
            'temperature' => 0.7
        ]);

        if ($response->successful()) {
            $aiReply = $response->json('choices.0.message.content') ?? 'Maaf, saya sedang mengalami kendala merespons.';
            return response()->json([
                'success' => true, 
                'reply' => $aiReply
            ]);
        }

        // Ambil pesan error dari Groq secara aman atau berikan teks fallback
        $errorBody = $response->body();
        $safeErrorMessage = "Maaf, sistem AI sedang mengalami gangguan koneksi. (Detail: " . substr(strip_tags($errorBody), 0, 100) . ")";

        return response()->json([
            'success' => false, 
            'reply' => $safeErrorMessage
        ], 200);
    }
}