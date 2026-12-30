import { synthesizePiperEnglish, warmUpPiperEnglish } from './piperEnglish';

let activeAbortController = null;
let activeAudio = null;
let audioCtxForTts = null;
let speechRequestCounter = 0;
let lastElement = null;
let lastTimestamp = 0;
let voicesLoadedFlag = false;

const ttsMemoryCache = new Map();

function sanitizeSpeechText(raw) {
    if (!raw) {
        return '';
    }

    let text = String(raw)
        .replace(/<=+|=+>|=+/g, ' ')
        .replace(/<-+|-+>/g, ' ')
        .replace(/[←→↗◀▶●•↻✓✕]/g, ' ')
        .replace(/\bSONIC-ZK\b/gi, 'Sonik Z K')
        .replace(/\b30D INFLOW\b/gi, '30-day inflow')
        .replace(/\b30D OUTFLOW\b/gi, '30-day outflow')
        .replace(/Rp\s*•+/g, 'balance hidden');

    text = text.replace(/([+-]?)\s*Rp\.?\s*(\d{1,3}(?:\.\d{3})+|\d+)\b/gi, (_m, sign, num) => {
        const numeric = Number(num.replace(/\./g, ''));
        const formatted = Number.isFinite(numeric) ? numeric.toLocaleString('en-US') : num.replace(/\./g, '');
        const prefix = sign === '+' ? 'plus ' : sign === '-' ? 'minus ' : '';
        return `${prefix}${formatted} rupiah`;
    });

    text = text.replace(/\b(\d+)\s*K\b/gi, '$1 thousand rupiah');

    return text.replace(/\s+/g, ' ').trim().slice(0, 360);
}

function resolveTtsConfig() {
    const dataset = document.body?.dataset || {};
    return {
        azureEnabled: dataset.ttsAzure === '1',
        ttsUrl: dataset.ttsUrl || '/tts',
        ttsVoice: dataset.ttsVoice || 'en-US-Andrew:DragonHDLatestNeural',
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
    };
}

function stopCurrentSpeech() {
    speechRequestCounter += 1;
    if (activeAbortController) {
        activeAbortController.abort();
        activeAbortController = null;
    }
    if (activeAudio) {
        activeAudio.pause();
        activeAudio.currentTime = 0;
        activeAudio = null;
    }
    if ('speechSynthesis' in window) {
        try {
            window.speechSynthesis.cancel();
        } catch {
            // Optional API.
        }
    }
}

function getEnglishVoiceDetails() {
    if (!('speechSynthesis' in window)) {
        return { voice: null, isNaturalMale: false, totalVoices: 0 };
    }

    const voices = window.speechSynthesis.getVoices() || [];
    const enVoices = voices.filter((v) => /^en([_-]|$)/i.test(v.lang || ''));
    if (enVoices.length === 0) {
        return { voice: null, isNaturalMale: false, totalVoices: voices.length };
    }

    const ranked = [
        enVoices.find((v) => /microsoft.*(andrew|ryan|guy|brian).*natural/i.test(v.name)),
        enVoices.find((v) => /(andrew|ryan|guy|brian|daniel|alex)/i.test(v.name)),
        enVoices.find((v) => /natural|neural|online/i.test(v.name)),
        enVoices.find((v) => /google/i.test(v.name)),
        enVoices[0],
    ].filter(Boolean);

    const picked = ranked[0] || null;
    const isNaturalMale = Boolean(picked && /andrew|ryan|guy|brian|daniel|alex|male/i.test(picked.name));

    return { voice: picked, isNaturalMale, totalVoices: voices.length };
}

function speakSynchronouslyWebSpeech(text, volumePercent = 65) {
    if (!('speechSynthesis' in window)) {
        return false;
    }
    const { voice, isNaturalMale } = getEnglishVoiceDetails();

    try {
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        if (voice) {
            utterance.voice = voice;
        }
        utterance.lang = voice?.lang || 'en-US';
        utterance.rate = 1.0;
        utterance.pitch = voice ? (isNaturalMale ? 1.0 : 0.94) : 0.96;
        utterance.volume = Math.max(0, Math.min(1, Number(volumePercent) / 100));
        window.speechSynthesis.speak(utterance);
        return true;
    } catch {
        return false;
    }
}

function playBlobAudio(objectUrl, volumePercent = 65, panValue = 0, pitchShiftRate = 1.0) {
    const audio = new Audio(objectUrl);
    const normalizedVol = Math.max(0, Math.min(1, Number(volumePercent) / 100));
    audio.volume = normalizedVol;
    if (pitchShiftRate !== 1.0) {
        audio.preservesPitch = false;
        audio.playbackRate = pitchShiftRate;
    }
    activeAudio = audio;

    try {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (AudioContextClass && panValue !== 0) {
            if (!audioCtxForTts) {
                audioCtxForTts = new AudioContextClass();
            }
            if (audioCtxForTts.state === 'suspended') {
                audioCtxForTts.resume().catch(() => {});
            }
            const source = audioCtxForTts.createMediaElementSource(audio);
            const panner = audioCtxForTts.createStereoPanner ? audioCtxForTts.createStereoPanner() : null;
            if (panner) {
                panner.pan.setValueAtTime(panValue, audioCtxForTts.currentTime);
                source.connect(panner).connect(audioCtxForTts.destination);
            } else {
                source.connect(audioCtxForTts.destination);
            }
        }
    } catch {
        // Fallback to standard HTMLAudioElement playback without stereo pan.
    }

    audio.play().catch(() => {});
}

function cacheAudioBlob(cleanText, blob) {
    const objectUrl = URL.createObjectURL(blob);
    if (ttsMemoryCache.size >= 80) {
        const oldestKey = ttsMemoryCache.keys().next().value;
        const oldestUrl = ttsMemoryCache.get(oldestKey);
        if (oldestUrl) {
            URL.revokeObjectURL(oldestUrl);
        }
        ttsMemoryCache.delete(oldestKey);
    }
    ttsMemoryCache.set(cleanText, objectUrl);
    return objectUrl;
}

export async function speakTts(rawText, volumePercent = 65, panValue = 0) {
    const vol = Math.max(0, Math.min(100, Number(volumePercent) || 0));
    const clean = sanitizeSpeechText(rawText);
    if (vol <= 0 || clean === '') {
        return;
    }

    stopCurrentSpeech();
    const requestId = speechRequestCounter;

    // 1. Instant cached MP3/WAV playback when already synthesized in memory.
    const cachedUrl = ttsMemoryCache.get(clean);
    if (cachedUrl) {
        playBlobAudio(cachedUrl, vol, panValue);
        return;
    }

    const { azureEnabled, ttsUrl, csrfToken } = resolveTtsConfig();

    // 2. If a paid Azure key is explicitly configured on server, synthesize DragonHDLatestNeural MP3.
    if (azureEnabled) {
        const controller = new AbortController();
        activeAbortController = controller;
        try {
            const res = await fetch(ttsUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'audio/mpeg, application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ text: clean }),
                signal: controller.signal,
            });
            if (requestId !== speechRequestCounter) {
                return;
            }
            const contentType = res.headers.get('Content-Type') || '';
            if (res.ok && contentType.includes('audio/')) {
                const blob = await res.blob();
                if (requestId !== speechRequestCounter) {
                    return;
                }
                const objectUrl = cacheAudioBlob(clean, blob);
                playBlobAudio(objectUrl, vol, panValue);
                return;
            }
        } catch (err) {
            if (err?.name === 'AbortError') {
                return;
            }
        } finally {
            if (activeAbortController === controller) {
                activeAbortController = null;
            }
        }
    }

    // 3. Free Mode Tier A: Instant synchronous native English voice (Edge Natural / Android / iOS / Windows).
    const { voice: nativeEnVoice } = getEnglishVoiceDetails();
    if (nativeEnVoice !== null) {
        speakSynchronouslyWebSpeech(clean, vol);
        return;
    }

    // 4. Free Mode Tier B: Browser lacks native English voice -> free open-source Piper VITS English ONNX.
    try {
        const wavBlob = await synthesizePiperEnglish(clean);
        if (requestId !== speechRequestCounter) {
            return;
        }
        if (wavBlob) {
            const objectUrl = cacheAudioBlob(clean, wavBlob);
            playBlobAudio(objectUrl, vol, panValue, 1.0);
            return;
        }
    } catch {
        // Fall through to browser Web Speech if CDN/ONNX unavailable offline.
    }

    if (requestId === speechRequestCounter) {
        speakSynchronouslyWebSpeech(clean, vol);
    }
}

function resolveInputLabel(el) {
    const id = el.getAttribute('id');
    let labelText = '';
    if (id) {
        const label = document.querySelector(`label[for="${CSS.escape(id)}"]`);
        labelText = label?.textContent || '';
    }
    if (!labelText) {
        labelText = el.getAttribute('aria-label') || el.getAttribute('placeholder') || el.getAttribute('name') || 'input';
    }
    const cleanLabel = sanitizeSpeechText(labelText);
    if (el.getAttribute('type') === 'password') {
        return `Secret field, ${cleanLabel}`;
    }
    return `Field ${cleanLabel}`;
}

function extractTouchPhrase(target) {
    if (!(target instanceof Element)) {
        return { text: '', pan: 0, el: null };
    }
    if (target.closest('[data-tts-ignore]')) {
        return { text: '', pan: 0, el: null };
    }

    const interactive = target.closest(
        '[data-tts], [data-atm-btn], [data-remote-paddle], [data-preview-atm-btn], button, a, input, select, textarea, label, [role="tab"], [role="radio"], [role="alert"], [role="status"], h1, h2, h3, .sonic-card',
    );
    if (!interactive) {
        return { text: '', pan: 0, el: null };
    }

    if (interactive.hasAttribute('data-atm-btn')) {
        const dir = interactive.getAttribute('data-atm-btn') || '';
        const dirWord = { left: 'Left button', center: 'Center button', right: 'Right button', reset: 'Reset main menu' }[dir] || 'ATM button';
        const label = interactive.querySelector(`[data-atm-label="${dir}"]`)?.textContent || interactive.textContent || '';
        const pan = dir === 'left' ? -0.9 : dir === 'right' ? 0.9 : 0;
        return { text: sanitizeSpeechText(`${dirWord}: ${label}`), pan, el: interactive };
    }

    if (interactive.hasAttribute('data-remote-paddle')) {
        const dir = interactive.getAttribute('data-remote-paddle') || '';
        const dirWord = { left: 'Left button', center: 'Center button', right: 'Right button' }[dir] || 'Remote button';
        const label = interactive.querySelector(`[data-remote-paddle-label="${dir}"]`)?.textContent || '';
        const pan = dir === 'left' ? -0.9 : dir === 'right' ? 0.9 : 0;
        return { text: sanitizeSpeechText(`${dirWord}: ${label}`), pan, el: interactive };
    }

    if (interactive.hasAttribute('data-preview-atm-btn')) {
        const dir = interactive.getAttribute('data-preview-atm-btn') || '';
        const dirWord = { left: 'Bank preview left button', center: 'Bank preview center button', right: 'Bank preview right button' }[dir] || 'Bank preview button';
        const label = interactive.querySelector(`[data-preview-atm-label="${dir}"]`)?.textContent || '';
        const pan = dir === 'left' ? -0.9 : dir === 'right' ? 0.9 : 0;
        return { text: sanitizeSpeechText(`${dirWord}: ${label}`), pan, el: interactive };
    }

    const explicit = interactive.getAttribute('data-tts');
    if (explicit) {
        return { text: sanitizeSpeechText(explicit), pan: 0, el: interactive };
    }

    if (interactive.matches('input, select, textarea')) {
        return { text: resolveInputLabel(interactive), pan: 0, el: interactive };
    }

    if (interactive.matches('button, a, [role="tab"], [role="radio"]')) {
        const text = interactive.getAttribute('aria-label') || interactive.getAttribute('title') || interactive.textContent || '';
        return { text: sanitizeSpeechText(text), pan: 0, el: interactive };
    }

    return {
        text: sanitizeSpeechText(interactive.textContent || '').slice(0, 160),
        pan: 0,
        el: interactive,
    };
}

const ACTION_SELECTOR = [
    'button',
    'a[href]',
    '[role="tab"]',
    '[role="radio"]',
    '[role="button"]',
    'input[type="submit"]',
    'input[type="button"]',
    'input[type="reset"]',
    'input[type="checkbox"]',
    'input[type="radio"]',
    'input[type="file"]',
    'label[for="qr-image-upload"]',
].join(', ');

let armedElement = null;
let lastDisarmedAt = 0;
let lastPointerControl = null;
let lastPointerAt = 0;
let skipNextFocusEl = null;

function disarmCurrentControl() {
    if (armedElement) {
        armedElement.removeAttribute('data-tts-armed');
        armedElement = null;
        lastDisarmedAt = Date.now();
    }
}

export function initTouchToSpeak(getVolume) {
    if ('speechSynthesis' in window) {
        const refreshVoices = () => {
            voicesLoadedFlag = true;
            window.speechSynthesis.getVoices();
        };
        window.speechSynthesis.addEventListener?.('voiceschanged', refreshVoices);
        refreshVoices();
    }

    // Only pre-warm free Piper English ONNX model when OS lacks any English SpeechSynthesis voice (e.g. headless Linux).
    const { azureEnabled } = resolveTtsConfig();
    if (!azureEnabled) {
        setTimeout(() => {
            const { voice } = getEnglishVoiceDetails();
            if (voicesLoadedFlag && voice === null) {
                warmUpPiperEnglish();
            }
        }, 1200);
    }

    const speakFromNonActionEvent = (evt) => {
        if (!(evt.target instanceof Element)) {
            return;
        }
        const actionEl = evt.target.closest(ACTION_SELECTOR);
        if (actionEl) {
            if (evt.type === 'pointerdown') {
                lastPointerControl = actionEl;
                lastPointerAt = Date.now();
                return;
            }
            if (evt.type === 'focusin') {
                if (skipNextFocusEl === actionEl) {
                    skipNextFocusEl = null;
                    return;
                }
                if (lastPointerControl === actionEl && Date.now() - lastPointerAt < 450) {
                    return;
                }
            }
        } else if (evt.type === 'pointerdown') {
            disarmCurrentControl();
        }

        const { text, pan, el } = extractTouchPhrase(evt.target);
        if (!text || !el) {
            return;
        }
        const now = Date.now();
        if (lastElement === el && now - lastTimestamp < 350) {
            return;
        }
        lastElement = el;
        lastTimestamp = now;
        const volume = typeof getVolume === 'function' ? getVolume() : 65;
        speakTts(text, volume, pan);
    };

    const handleDoubleTapCapture = (evt) => {
        if (!(evt.target instanceof Element) || evt.isTrusted === false) {
            return;
        }
        const actionEl = evt.target.closest(ACTION_SELECTOR);
        if (!actionEl) {
            return;
        }
        if (actionEl.matches('[disabled], [aria-disabled="true"]') || actionEl.closest('[data-tts-direct]')) {
            return;
        }
        if (actionEl.matches('input[type="file"]') && Date.now() - lastDisarmedAt < 250) {
            return;
        }

        if (armedElement !== actionEl) {
            evt.preventDefault();
            evt.stopPropagation();
            evt.stopImmediatePropagation();

            disarmCurrentControl();
            armedElement = actionEl;
            actionEl.setAttribute('data-tts-armed', 'true');
            skipNextFocusEl = actionEl;
            actionEl.focus?.({ preventScroll: true });

            const { text, pan } = extractTouchPhrase(actionEl);
            const spoken = text ? `${text}. Tap once more to select.` : 'Tap once more to select.';
            const volume = typeof getVolume === 'function' ? getVolume() : 65;
            speakTts(spoken, volume, pan);
            return;
        }

        // Second tap confirms the action: clear armed state so subsequent screen buttons require 2 taps too.
        disarmCurrentControl();
    };

    document.addEventListener('click', handleDoubleTapCapture, { capture: true });
    document.addEventListener('pointerdown', speakFromNonActionEvent, { passive: true });
    document.addEventListener('focusin', speakFromNonActionEvent, { passive: true });
}
