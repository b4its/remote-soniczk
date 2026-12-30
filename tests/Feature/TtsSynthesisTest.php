<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

it('synthesizes Indonesian TTS with Azure id-ID-Ardi:DragonHDLatestNeural or falls back cleanly when key is missing', function (): void {
    Cache::flush();
    config([
        'services.azure_speech.key' => '',
        'services.azure_speech.voice' => 'id-ID-Ardi:DragonHDLatestNeural',
    ]);

    Http::fake([
        '*/api/tts' => Http::response([
            'fallback' => true,
            'reason' => 'azure_speech_key_not_configured',
        ], 503),
        'https://southeastasia.tts.speech.microsoft.com/cognitiveservices/v1' => Http::response('SONICZK-MP3', 200, [
            'Content-Type' => 'audio/mpeg',
        ]),
    ]);

    $token = 'soniczk-tts-token';

    $this->withSession(['_token' => $token])
        ->postJson(route('tts.synthesize'), [
            '_token' => $token,
            'text' => 'Tombol kanan: Transfer',
        ])
        ->assertStatus(503)
        ->assertJson([
            'fallback' => true,
            'voice' => 'id-ID-Ardi:DragonHDLatestNeural',
            'lang' => 'id-ID',
        ]);

    config([
        'services.azure_speech.key' => 'sonic-azure-key',
        'services.azure_speech.region' => 'southeastasia',
    ]);

    $okResp = $this->withSession(['_token' => $token])
        ->post(route('tts.synthesize'), [
            '_token' => $token,
            'text' => 'Tombol kanan: Transfer',
        ])
        ->assertOk()
        ->assertHeader('Content-Type', 'audio/mpeg')
        ->assertHeader('X-TTS-Voice', 'id-ID-Ardi:DragonHDLatestNeural');

    expect($okResp->getContent())->toBe('SONICZK-MP3');

    Http::assertSent(static function ($request): bool {
        return $request->url() === 'https://southeastasia.tts.speech.microsoft.com/cognitiveservices/v1'
            && str_contains($request->body(), 'id-ID-Ardi:DragonHDLatestNeural');
    });
});
