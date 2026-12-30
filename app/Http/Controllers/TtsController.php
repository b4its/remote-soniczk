<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\AzureTtsSynthesizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Generates Azure DragonHD English speech audio for visually impaired remote users.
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
                'mode' => 'free_neural_en',
                'reason' => $tts->isConfigured() ? 'azure_synthesis_unavailable' : 'using_free_neural_english_tts',
                'voice' => 'en-US Natural / Piper en_US-ryan-medium',
                'lang' => 'en-US',
            ], 200);
        }

        return response($audio, 200, [
            'Content-Type' => 'audio/mpeg',
            'Cache-Control' => 'private, max-age=86400',
            'X-TTS-Voice' => $tts->voiceName(),
        ]);
    }
}
