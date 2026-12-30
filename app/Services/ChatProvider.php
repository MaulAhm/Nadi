<?php

namespace App\Services;

use App\Exceptions\ChatException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Jembatan ke penyedia model bahasa. Dipilih lewat CHATBOT_PROVIDER di .env:
 *   gemini    (bawaan, ada paket gratis)
 *   anthropic (Claude, berbayar)
 * Kunci API hanya dibaca di server dan tidak pernah dikirim ke browser.
 */
class ChatProvider
{
    private const GEMINI_URL = 'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent';

    private const ANTHROPIC_URL = 'https://api.anthropic.com/v1/messages';

    public function provider(): ?string
    {
        $name = strtolower((string) config('nadi.chatbot.provider'));

        return in_array($name, ['gemini', 'anthropic'], true) ? $name : null;
    }

    public function configured(): bool
    {
        $provider = $this->provider();

        return $provider !== null && filled(config("nadi.chatbot.$provider.api_key"));
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages  berselang-seling, diawali 'user'
     *
     * @throws ChatException
     */
    public function reply(string $system, array $messages): string
    {
        if (! $this->configured()) {
            throw new ChatException('Asisten belum diaktifkan oleh pengelola.', 503);
        }

        $provider = $this->provider();

        try {
            $response = $provider === 'gemini'
                ? $this->callGemini($system, $messages)
                : $this->callAnthropic($system, $messages);
        } catch (ConnectionException $e) {
            Log::warning("Asisten AI ($provider) tidak terjangkau: ".$e->getMessage());

            throw new ChatException('Asisten sedang tidak dapat dihubungi. Coba lagi nanti.', 502);
        }

        if ($response->status() === 429) {
            throw new ChatException('Asisten sedang sibuk. Coba lagi sebentar lagi.', 429);
        }

        $reply = $provider === 'gemini' ? $this->geminiText($response) : $this->anthropicText($response);

        if ($response->failed() || $reply === '') {
            // Catat jenis galat saja, tanpa isi percakapan dan tanpa kunci.
            Log::warning("Asisten AI ($provider) membalas tidak terduga", [
                'status' => $response->status(),
                'type' => $response->json('error.status') ?? $response->json('error.type'),
                'reason' => $response->json('error.message') ? mb_substr((string) $response->json('error.message'), 0, 200) : null,
                'finish' => $response->json('candidates.0.finishReason'),
            ]);

            throw new ChatException('Asisten sedang bermasalah. Coba lagi nanti.', 502);
        }

        return $reply;
    }

    private function callGemini(string $system, array $messages): Response
    {
        $cfg = config('nadi.chatbot.gemini');

        return Http::withHeaders(['x-goog-api-key' => $cfg['api_key']])
            ->timeout((int) config('nadi.chatbot.timeout'))
            ->acceptJson()
            ->asJson()
            ->post(sprintf(self::GEMINI_URL, $cfg['model']), [
                'systemInstruction' => ['parts' => [['text' => $system]]],
                'contents' => array_map(fn ($m) => [
                    'role' => $m['role'] === 'assistant' ? 'model' : 'user',
                    'parts' => [['text' => $m['content']]],
                ], $messages),
                'generationConfig' => [
                    'maxOutputTokens' => (int) $cfg['max_tokens'],
                    'temperature' => 0.3,
                ],
            ]);
    }

    private function geminiText(Response $response): string
    {
        return trim(collect($response->json('candidates.0.content.parts', []))
            ->pluck('text')
            ->filter()
            ->implode(''));
    }

    private function callAnthropic(string $system, array $messages): Response
    {
        $cfg = config('nadi.chatbot.anthropic');

        return Http::withHeaders(['x-api-key' => $cfg['api_key'], 'anthropic-version' => '2023-06-01'])
            ->timeout((int) config('nadi.chatbot.timeout'))
            ->acceptJson()
            ->asJson()
            ->post(self::ANTHROPIC_URL, [
                'model' => $cfg['model'],
                'max_tokens' => (int) $cfg['max_tokens'],
                'system' => $system,
                'messages' => $messages,
            ]);
    }

    private function anthropicText(Response $response): string
    {
        return trim(collect($response->json('content', []))
            ->where('type', 'text')
            ->pluck('text')
            ->implode("\n"));
    }
}
