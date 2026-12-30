<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Synthesizes English accessibility TTS audio using Microsoft Azure Speech
 * voice en-US-Andrew:DragonHDLatestNeural (directly or via connected Bank API).
 */
final class AzureTtsSynthesizer
{
    public const string DEFAULT_VOICE = 'en-US-Andrew:DragonHDLatestNeural';

    public function isConfigured(): bool
    {
        return filled(config('services.azure_speech.key'));
    }

    public function voiceName(): string
    {
        $configured = (string) config('services.azure_speech.voice', self::DEFAULT_VOICE);

        return trim($configured) !== '' ? trim($configured) : self::DEFAULT_VOICE;
    }

    public function synthesize(string $rawText): ?string
    {
        $text = $this->normalizeText($rawText);
        if ($text === '') {
            return null;
        }

        $voice = $this->voiceName();
        $key = trim((string) config('services.azure_speech.key', ''));
        $region = trim((string) config('services.azure_speech.region', 'southeastasia')) ?: 'southeastasia';
        $cacheKey = 'azure_tts:'.sha1("{$region}|{$voice}|{$text}");

        /** @var string|null $cached */
        $cached = Cache::get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $audio = $key !== ''
            ? $this->callAzureDirect($text, $key, $region, $voice)
            : $this->callBankProxy($text);

        if ($audio === null || $audio === '') {
            return null;
        }

        Cache::put($cacheKey, $audio, now()->addDays(7));

        return $audio;
    }

    private function callAzureDirect(string $text, string $key, string $region, string $voice): ?string
    {
        $escaped = htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $ssml = '<speak version="1.0" xmlns="http://www.w3.org/2001/10/synthesis" xml:lang="en-US">'
            .'<voice name="'.htmlspecialchars($voice, ENT_XML1 | ENT_QUOTES, 'UTF-8').'">'
            .$escaped
            .'</voice>'
            .'</speak>';

        try {
            $response = Http::withHeaders([
                'Ocp-Apim-Subscription-Key' => $key,
                'Content-Type' => 'application/ssml+xml',
                'X-Microsoft-OutputFormat' => 'audio-24khz-48kbitrate-mono-mp3',
                'User-Agent' => 'SonicZkAccessibilityTTS/1.0',
            ])
                ->timeout(8)
                ->withBody($ssml, 'application/ssml+xml')
                ->post("https://{$region}.tts.speech.microsoft.com/cognitiveservices/v1");
        } catch (ConnectionException) {
            return null;
        }

        return $response->successful() ? $response->body() : null;
    }

    private function callBankProxy(string $text): ?string
    {
        $bankUrl = rtrim((string) config('services.banksonic.url', ''), '/');
        if ($bankUrl === '') {
            return null;
        }

        try {
            $response = Http::timeout(8)->post("{$bankUrl}/api/tts", [
                'text' => $text,
            ]);
        } catch (ConnectionException) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $contentType = (string) $response->header('Content-Type');

        return str_contains($contentType, 'audio/') ? $response->body() : null;
    }

    public function normalizeText(string $text): string
    {
        $clean = preg_replace('/\s+/u', ' ', trim($text)) ?? trim($text);

        return mb_substr($clean, 0, 380);
    }
}
