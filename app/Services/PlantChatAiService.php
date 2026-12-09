<?php

namespace App\Services;

use App\Models\AiChatMessage;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PlantChatAiService
{
    protected string $geminiBaseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';

    /**
     * Menghasilkan balasan AI berdasarkan riwayat percakapan pada sesi saat ini.
     *
     * @param  Collection<int, AiChatMessage>  $history
     */
    public function reply(Collection $history, string $latestMessage): string
    {
        $apiKey = config('services.gemini.key') ?: config('services.ai.key');
        $geminiModel = config('services.gemini.model', 'gemini-3.5-flash-lite');
        $baseUrl = config('services.ai.base_url', 'https://api.openai.com/v1');
        $openAiModel = config('services.ai.model', 'gpt-4o-mini');

        $isOpenAI = ! empty($apiKey) && str_starts_with($apiKey, 'sk-');
        $isGemini = ! empty($apiKey) && ! $isOpenAI;

        if ($isGemini) {
            try {
                return $this->callGemini($apiKey, $geminiModel, $history, $latestMessage);
            } catch (Exception $e) {
                Log::warning('Gemini Chat AI gagal: ' . $e->getMessage());
            }
        } elseif ($isOpenAI) {
            try {
                return $this->callOpenAI($apiKey, $baseUrl, $openAiModel, $history, $latestMessage);
            } catch (Exception $e) {
                Log::warning('OpenAI Chat AI gagal: ' . $e->getMessage());
            }
        }

        return 'Maaf, asisten AI sedang tidak dapat terhubung ke server AI saat ini. Silakan periksa koneksi internet atau coba beberapa saat lagi. Sementara itu, Anda dapat melihat panduan penanganan penyakit pada menu Ensiklopedia Hama.';
    }

    protected function systemInstruction(): string
    {
        return 'Anda adalah "Sahabat Tani", Asisten Agronomi AI untuk platform "PanenTepat". '
            . 'Tugas Anda adalah membantu petani dan pengguna berkonsultasi mengenai kesehatan tanaman sayuran '
            . '(terutama Cabai Merah, Tomat, Sawi Pakcoy, Bayam Hijau, dan Kangkung), hama, penyakit tanaman, '
            . 'pemupukan organik maupun kimiawi yang aman, serta teknik budidaya. '
            . 'Jawab selalu dalam Bahasa Indonesia yang ramah, jelas, terstruktur (gunakan poin-poin bila perlu), '
            . 'praktis, dan mudah dipahami oleh petani.';
    }

    protected function callGemini(string $apiKey, string $model, Collection $history, string $latestMessage): string
    {
        $contents = [];

        // Ambil maksimal 12 pesan terakhir agar konteks tetap ringan dan cepat
        foreach ($history->take(-12) as $msg) {
            $contents[] = [
                'role' => $msg->role === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $msg->content]],
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $latestMessage]],
        ];

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $this->systemInstruction()]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.6,
                'maxOutputTokens' => 1024,
            ],
        ];

        $url = "{$this->geminiBaseUrl}/{$model}:generateContent";

        $response = Http::timeout(30)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'x-goog-api-key' => $apiKey,
            ])
            ->post($url, $payload);

        if ($response->failed()) {
            throw new \RuntimeException('HTTP ' . $response->status() . ': ' . $response->body());
        }

        $text = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? null;
        if (empty($text)) {
            throw new \RuntimeException('Respons teks Gemini kosong.');
        }

        return trim($text);
    }

    protected function callOpenAI(string $apiKey, string $baseUrl, string $model, Collection $history, string $latestMessage): string
    {
        $messages = [
            ['role' => 'system', 'content' => $this->systemInstruction()],
        ];

        foreach ($history->take(-12) as $msg) {
            $messages[] = [
                'role' => $msg->role,
                'content' => $msg->content,
            ];
        }

        $messages[] = ['role' => 'user', 'content' => $latestMessage];

        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type' => 'application/json',
            ])
            ->post(rtrim($baseUrl, '/') . '/chat/completions', [
                'model' => $model,
                'messages' => $messages,
                'max_tokens' => 1024,
                'temperature' => 0.6,
            ]);

        if ($response->failed()) {
            throw new \RuntimeException('HTTP ' . $response->status());
        }

        $text = $response->json()['choices'][0]['message']['content'] ?? null;
        if (empty($text)) {
            throw new \RuntimeException('Respons teks OpenAI kosong.');
        }

        return trim($text);
    }
}
