let audioCtx = null;

function getAudioContext() {
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    if (!AudioContextClass) {
        return null;
    }
    if (!audioCtx) {
        audioCtx = new AudioContextClass();
    }
    if (audioCtx.state === 'suspended') {
        audioCtx.resume().catch(() => {});
    }
    return audioCtx;
}

export function playSpatialTone(panValue = 0, frequency = 523.25, duration = 0.16) {
    const ctx = getAudioContext();
    if (!ctx) {
        return;
    }

    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    const panner = ctx.createStereoPanner ? ctx.createStereoPanner() : null;

    osc.type = 'sine';
    osc.frequency.setValueAtTime(frequency, ctx.currentTime);

    gain.gain.setValueAtTime(0.0001, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.08, ctx.currentTime + 0.02);
    gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + duration);

    if (panner) {
        panner.pan.setValueAtTime(panValue, ctx.currentTime);
        osc.connect(gain).connect(panner).connect(ctx.destination);
    } else {
        osc.connect(gain).connect(ctx.destination);
    }

    osc.start();
    osc.stop(ctx.currentTime + duration + 0.02);
}

export function speakCue(text) {
    if (!('speechSynthesis' in window)) {
        return;
    }
    try {
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'en-US';
        utterance.rate = 1.0;
        utterance.volume = 0.55;
        window.speechSynthesis.speak(utterance);
    } catch {
        // Speech synthesis is optional.
    }
}

export function initSonicZkApp() {
    // 01 Ready to Tap: Test 3D Spatial Audio button
    const spatialTestBtn = document.getElementById('test-spatial-audio-btn');
    if (spatialTestBtn) {
        spatialTestBtn.addEventListener('click', () => {
            const status = document.getElementById('spatial-audio-status');
            if (status) {
                status.textContent = 'Playing 3D spatial sweep: Left, Center, Right';
            }
            playSpatialTone(-0.9, 392, 0.16);
            setTimeout(() => playSpatialTone(0, 523.25, 0.16), 240);
            setTimeout(() => playSpatialTone(0.9, 659.25, 0.18), 480);
            speakCue('3D spatial audio ready. Left, center, right.');
        });
    }

    // 02 Preferences: Radio options, Spatial segmented control, and BLE toggle
    document.querySelectorAll('[data-auth-choice]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const value = btn.getAttribute('data-auth-choice') || 'fingerprint';
            const input = document.getElementById('auth_method_input');
            if (input) {
                input.value = value;
            }
            document.querySelectorAll('[data-auth-choice]').forEach((row) => {
                const active = row.getAttribute('data-auth-choice') === value;
                row.setAttribute('aria-checked', active ? 'true' : 'false');
                row.querySelector('[data-auth-dot]')?.classList.toggle('hidden', !active);
                row.querySelector('[data-auth-check]')?.classList.toggle('hidden', !active);
                row.querySelector('[data-auth-box]')?.classList.toggle('border-plum', active);
                row.querySelector('[data-auth-box]')?.classList.toggle('border-hairline', !active);
            });
            playSpatialTone(0, 480, 0.08);
        });
    });

    const dirMeta = {
        left: { pan: -0.9, freq: 392, cue: 'Spatial audio set to left.' },
        center: { pan: 0.0, freq: 523.25, cue: 'Spatial audio set to center.' },
        right: { pan: 0.9, freq: 659.25, cue: 'Spatial audio set to right.' },
    };

    document.querySelectorAll('[data-dir-choice]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const dir = btn.getAttribute('data-dir-choice') || 'center';
            const input = document.getElementById('spatial_direction_input');
            if (input) {
                input.value = dir;
            }
            document.querySelectorAll('[data-dir-choice]').forEach((seg) => {
                const active = seg.getAttribute('data-dir-choice') === dir;
                seg.setAttribute('aria-pressed', active ? 'true' : 'false');
                seg.classList.toggle('bg-plum', active);
                seg.classList.toggle('text-paper', active);
                seg.classList.toggle('text-ink-muted', !active);
            });
            const meta = dirMeta[dir] || dirMeta.center;
            playSpatialTone(meta.pan, meta.freq, 0.14);
            speakCue(meta.cue);
        });
    });

    const bleButtons = document.querySelectorAll('[data-ble-toggle]');
    if (bleButtons.length > 0) {
        bleButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const input = document.getElementById('ble_fallback_input');
                const enabled = input?.value !== '1';
                if (input) {
                    input.value = enabled ? '1' : '0';
                }
                bleButtons.forEach((toggle) => {
                    toggle.setAttribute('aria-pressed', enabled ? 'true' : 'false');
                    toggle.classList.toggle('bg-plum', enabled);
                    toggle.classList.toggle('bg-ink-muted', !enabled);
                    const label = toggle.querySelector('[data-ble-label]');
                    if (label) {
                        label.textContent = enabled ? 'ON' : 'OFF';
                    }
                });
            });
        });
    }

    // 03 Active Private Session: waveform animation, timer & spatial zone selection
    const waveform = document.getElementById('session-waveform');
    if (waveform) {
        let seconds = 42;
        const timerEl = document.getElementById('session-timer-display');
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        setInterval(() => {
            seconds += 1;
            if (timerEl) {
                const mm = String(Math.floor(seconds / 60)).padStart(2, '0');
                const ss = String(seconds % 60).padStart(2, '0');
                timerEl.textContent = `${mm}:${ss} • ENCRYPTED`;
            }
            if (!prefersReducedMotion) {
                waveform.querySelectorAll('.sonic-wave-bar').forEach((bar, index) => {
                    const height = 18 + ((index * 17 + Date.now() / 160) % 68);
                    bar.style.height = `${Math.round(height)}%`;
                });
            }
        }, 900);

        document.querySelectorAll('[data-session-zone]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const zone = btn.getAttribute('data-session-zone') || 'right';
                const input = document.getElementById('session_zone_input');
                if (input) {
                    input.value = zone;
                }
                document.querySelectorAll('[data-session-zone]').forEach((b) => {
                    const active = b.getAttribute('data-session-zone') === zone;
                    b.classList.toggle('bg-plum', active);
                    b.classList.toggle('border-plum-soft', active);
                    b.classList.toggle('bg-obsidian-panel', !active);
                    b.classList.toggle('border-obsidian-border', !active);
                });
                const meta = dirMeta[zone] || dirMeta.right;
                playSpatialTone(meta.pan, meta.freq, 0.16);
            });
        });
    }

    // 04 Zero-Knowledge Authorization: progress transition
    const zkpProgress = document.getElementById('zkp-progress-bar');
    if (zkpProgress) {
        setTimeout(() => {
            zkpProgress.classList.remove('w-2/3');
            zkpProgress.classList.add('w-full');
            const counter = document.getElementById('zkp-step-counter');
            if (counter) {
                counter.textContent = '03 / 03';
            }
        }, 650);
    }

    // 05 Audio Receipt: voice readout replay
    const replayReceiptBtn = document.getElementById('replay-receipt-audio-btn');
    if (replayReceiptBtn) {
        replayReceiptBtn.addEventListener('click', () => {
            const amount = replayReceiptBtn.getAttribute('data-amount') || 'Rp 500.000';
            playSpatialTone(0, 587.33, 0.14);
            setTimeout(() => playSpatialTone(0, 880, 0.2), 140);
            speakCue(`Cash withdrawal authorized for ${amount}. Collect your cash from the ATM slot.`);
        });
    }
}
