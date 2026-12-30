<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\AzureTtsSynthesizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Generates Azure DragonHD Indonesian speech audio for visually impaired remote users.
 */
final class TtsController extends Controller
{
    public function synthesize(Request $request, AzureTtsSynthesizer $tts): Response|JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'min:1', 'max:400'],
        ]);

        $audio = $tts->synthesize((string) $validated['text']);
        if ($audio === null) {
            return response()->json([
                'fallback' => true,
                'reason' => $tts->isConfigured() ? 'azure_synthesis_unavailable' : 'azure_speech_key_not_configured',
                'voice' => $tts->voiceName(),
                'lang' => 'id-ID',
            ], 503);
        }

        return response($audio, 200, [
            'Content-Type' => 'audio/mpeg',
            'Cache-Control' => 'private, max-age=86400',
            'X-TTS-Voice' => $tts->voiceName(),
        ]);
    }
}
