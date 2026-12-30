let activeAbortController = null;
let activeAudio = null;
let audioCtxForTts = null;
let azureUnavailable = false;
let lastElement = null;
let lastTimestamp = 0;

const ttsMemoryCache = new Map();

function sanitizeSpeechText(raw) {
    if (!raw) {
        return '';
    }

    return String(raw)
        .replace(/<=+|=+>|=+/g, ' ')
        .replace(/<-+|-+>/g, ' ')
        .replace(/[←→↗◀▶●•↻✓✕]/g, ' ')
        .replace(/\s+/g, ' ')
        .trim()
        .slice(0, 360);
}

function resolveTtsConfig() {
    const dataset = document.body?.dataset || {};
    return {
        ttsUrl: dataset.ttsUrl || '/tts',
        ttsVoice: dataset.ttsVoice || 'id-ID-Ardi:DragonHDLatestNeural',
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
    };
}

function stopCurrentSpeech() {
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

function getIndonesianBrowserVoice() {
    if (!('speechSynthesis' in window)) {
        return null;
    }
    const voices = window.speechSynthesis.getVoices() || [];
    return (
        voices.find((v) => /ardi/i.test(v.name) && /^id/i.test(v.lang))
        || voices.find((v) => /^id[-_]?id$/i.test(v.lang))
        || voices.find((v) => /^id/i.test(v.lang))
        || null
    );
}

function speakBrowserFallback(text, volumePercent = 65) {
    if (!('speechSynthesis' in window)) {
        return;
    }
    try {
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        const voice = getIndonesianBrowserVoice();
        if (voice) {
            utterance.voice = voice;
        }
        utterance.lang = 'id-ID';
        utterance.rate = 1.0;
        utterance.volume = Math.max(0, Math.min(1, Number(volumePercent) / 100));
        window.speechSynthesis.speak(utterance);
    } catch {
        // Ignore if speech synthesis is unavailable.
    }
}

function playBlobAudio(objectUrl, volumePercent = 65, panValue = 0) {
    const audio = new Audio(objectUrl);
    const normalizedVol = Math.max(0, Math.min(1, Number(volumePercent) / 100));
    audio.volume = normalizedVol;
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

export async function speakTts(rawText, volumePercent = 65, panValue = 0) {
    const vol = Math.max(0, Math.min(100, Number(volumePercent) || 0));
    const clean = sanitizeSpeechText(rawText);
    if (vol <= 0 || clean === '') {
        return;
    }

    stopCurrentSpeech();

    const cachedUrl = ttsMemoryCache.get(clean);
    if (cachedUrl) {
        playBlobAudio(cachedUrl, vol, panValue);
        return;
    }

    if (azureUnavailable) {
        speakBrowserFallback(clean, vol);
        return;
    }

    const { ttsUrl, csrfToken } = resolveTtsConfig();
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

        const contentType = res.headers.get('Content-Type') || '';
        if (res.ok && contentType.includes('audio/')) {
            const blob = await res.blob();
            const objectUrl = URL.createObjectURL(blob);
            if (ttsMemoryCache.size >= 80) {
                const oldestKey = ttsMemoryCache.keys().next().value;
                const oldestUrl = ttsMemoryCache.get(oldestKey);
                if (oldestUrl) {
                    URL.revokeObjectURL(oldestUrl);
                }
                ttsMemoryCache.delete(oldestKey);
            }
            ttsMemoryCache.set(clean, objectUrl);
            playBlobAudio(objectUrl, vol, panValue);
            return;
        }

        if (res.status === 503) {
            const payload = await res.json().catch(() => null);
            if (payload?.reason === 'azure_speech_key_not_configured') {
                azureUnavailable = true;
            }
        }

        speakBrowserFallback(clean, vol);
    } catch (err) {
        if (err?.name !== 'AbortError') {
            speakBrowserFallback(clean, vol);
        }
    } finally {
        if (activeAbortController === controller) {
            activeAbortController = null;
        }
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
        labelText = el.getAttribute('aria-label') || el.getAttribute('placeholder') || el.getAttribute('name') || 'isian';
    }
    const cleanLabel = sanitizeSpeechText(labelText);
    if (el.getAttribute('type') === 'password') {
        return `Kolom rahasia, ${cleanLabel}`;
    }
    return `Kolom ${cleanLabel}`;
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
        const dirWord = { left: 'Tombol kiri', center: 'Tombol tengah', right: 'Tombol kanan', reset: 'Reset menu utama' }[dir] || 'Tombol ATM';
        const label = interactive.querySelector(`[data-atm-label="${dir}"]`)?.textContent || interactive.textContent || '';
        const pan = dir === 'left' ? -0.9 : dir === 'right' ? 0.9 : 0;
        return { text: sanitizeSpeechText(`${dirWord}: ${label}`), pan, el: interactive };
    }

    if (interactive.hasAttribute('data-remote-paddle')) {
        const dir = interactive.getAttribute('data-remote-paddle') || '';
        const dirWord = { left: 'Tombol kiri', center: 'Tombol tengah', right: 'Tombol kanan' }[dir] || 'Tombol remote';
        const label = interactive.querySelector(`[data-remote-paddle-label="${dir}"]`)?.textContent || '';
        const pan = dir === 'left' ? -0.9 : dir === 'right' ? 0.9 : 0;
        return { text: sanitizeSpeechText(`${dirWord}: ${label}`), pan, el: interactive };
    }

    if (interactive.hasAttribute('data-preview-atm-btn')) {
        const dir = interactive.getAttribute('data-preview-atm-btn') || '';
        const dirWord = { left: 'Layar bank kiri', center: 'Layar bank tengah', right: 'Layar bank kanan' }[dir] || 'Layar bank';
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

export function initTouchToSpeak(getVolume) {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.getVoices();
    }

    const speakFromEvent = (evt) => {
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

    document.addEventListener('pointerdown', speakFromEvent, { passive: true });
    document.addEventListener('focusin', speakFromEvent, { passive: true });
}
