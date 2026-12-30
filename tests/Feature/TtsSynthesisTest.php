<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

it('synthesizes English TTS with Azure en-US-Andrew:DragonHDLatestNeural or falls back cleanly when key is missing', function (): void {
    Cache::flush();
    config([
        'services.azure_speech.key' => '',
        'services.azure_speech.voice' => 'en-US-Andrew:DragonHDLatestNeural',
    ]);

    Http::fake([
        '*/api/tts' => Http::response([
            'fallback' => true,
            'mode' => 'free_neural_en',
        ], 200),
        'https://southeastasia.tts.speech.microsoft.com/cognitiveservices/v1' => Http::response('SONICZK-MP3', 200, [
            'Content-Type' => 'audio/mpeg',
        ]),
    ]);

    $token = 'soniczk-tts-token';

    $this->withSession(['_token' => $token])
        ->postJson(route('tts.synthesize'), [
            '_token' => $token,
            'text' => 'Right button: Transfer',
        ])
        ->assertOk()
        ->assertJson([
            'fallback' => true,
            'mode' => 'free_neural_en',
            'lang' => 'en-US',
        ]);

    config([
        'services.azure_speech.key' => 'sonic-azure-key',
        'services.azure_speech.region' => 'southeastasia',
    ]);

    $okResp = $this->withSession(['_token' => $token])
        ->post(route('tts.synthesize'), [
            '_token' => $token,
            'text' => 'Right button: Transfer',
        ])
        ->assertOk()
        ->assertHeader('Content-Type', 'audio/mpeg')
        ->assertHeader('X-TTS-Voice', 'en-US-Andrew:DragonHDLatestNeural');

    expect($okResp->getContent())->toBe('SONICZK-MP3');

    Http::assertSent(static function ($request): bool {
        return $request->url() === 'https://southeastasia.tts.speech.microsoft.com/cognitiveservices/v1'
            && str_contains($request->body(), 'en-US-Andrew:DragonHDLatestNeural');
    });
});
