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

function clampVolume(value) {
    const numeric = Number(value);
    if (Number.isNaN(numeric)) {
        return 65;
    }
    return Math.max(0, Math.min(100, numeric));
}

function gainForVolume(volumePercent, maxGain = 0.22) {
    const clamped = clampVolume(volumePercent);
    if (clamped <= 0) {
        return 0;
    }
    const normalized = clamped / 100;
    return Math.max(0.001, maxGain * Math.pow(normalized, 1.5));
}

function describeVolumeLevel(volumePercent) {
    const v = clampVolume(volumePercent);
    if (v === 0) {
        return 'Muted';
    }
    if (v <= 35) {
        return 'Low';
    }
    if (v <= 75) {
        return 'Adaptive';
    }
    return 'High';
}

export function playSpatialTone(panValue = 0, frequency = 523.25, duration = 0.16, volumePercent = 65) {
    const peakGain = gainForVolume(volumePercent, 0.24);
    if (peakGain <= 0) {
        return;
    }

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
    gain.gain.exponentialRampToValueAtTime(peakGain, ctx.currentTime + 0.02);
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

export function playClickerTone(pulseCount = 1, volumePercent = 50) {
    const peakGain = gainForVolume(volumePercent, 0.18);
    if (peakGain <= 0) {
        return;
    }

    const ctx = getAudioContext();
    if (!ctx) {
        return;
    }

    const count = Math.max(1, Math.min(3, pulseCount));
    for (let i = 0; i < count; i++) {
        const startAt = ctx.currentTime + i * 0.09;
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();

        osc.type = 'triangle';
        osc.frequency.setValueAtTime(920, startAt);

        gain.gain.setValueAtTime(0.0001, startAt);
        gain.gain.exponentialRampToValueAtTime(peakGain, startAt + 0.008);
        gain.gain.exponentialRampToValueAtTime(0.0001, startAt + 0.055);

        osc.connect(gain).connect(ctx.destination);
        osc.start(startAt);
        osc.stop(startAt + 0.065);
    }
}

export function speakCue(text, volumePercent = 65) {
    const clamped = clampVolume(volumePercent);
    if (clamped <= 0 || !('speechSynthesis' in window)) {
        return;
    }
    try {
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'en-US';
        utterance.rate = 1.0;
        utterance.volume = clamped / 100;
        window.speechSynthesis.speak(utterance);
    } catch {
        // Speech synthesis is optional.
    }
}

export function initSonicZkApp() {
    const dataset = document.body.dataset;
    const settings = {
        eyewearVolume: clampVolume(dataset.eyewearVolume ?? 65),
        clickerEnabled: dataset.clickerEnabled !== '0',
        clickerVolume: clampVolume(dataset.clickerVolume ?? 50),
    };

    const dirMeta = {
        left: { pan: -0.9, freq: 392, pulses: 1, cue: 'Spatial audio set to left.' },
        center: { pan: 0.0, freq: 523.25, pulses: 2, cue: 'Spatial audio set to center.' },
        right: { pan: 0.9, freq: 659.25, pulses: 3, cue: 'Spatial audio set to right.' },
    };

    // 01 Ready to Tap: Test 3D Spatial Audio synced with eyewearVolume
    const spatialTestBtn = document.getElementById('test-spatial-audio-btn');
    if (spatialTestBtn) {
        spatialTestBtn.addEventListener('click', () => {
            const status = document.getElementById('spatial-audio-status');
            if (settings.eyewearVolume === 0) {
                if (status) {
                    status.textContent = 'Bone-conduction eyewear volume is muted (0%). Adjust in Preferences.';
                }
                return;
            }
            if (status) {
                status.textContent = `Playing 3D spatial sweep at ${settings.eyewearVolume}% eyewear volume`;
            }
            playSpatialTone(-0.9, 392, 0.16, settings.eyewearVolume);
            setTimeout(() => playSpatialTone(0, 523.25, 0.16, settings.eyewearVolume), 240);
            setTimeout(() => playSpatialTone(0.9, 659.25, 0.18, settings.eyewearVolume), 480);
            speakCue('3D spatial audio ready. Left, center, right.', settings.eyewearVolume);
        });
    }

    // 02 Preferences: Auth methods, Spatial direction, BLE, Eyewear volume, Pocket Clicker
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
            if (value === 'clicker' && settings.clickerEnabled) {
                playClickerTone(2, settings.clickerVolume);
            } else {
                playSpatialTone(0, 480, 0.08, settings.eyewearVolume);
            }
        });
    });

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
            playSpatialTone(meta.pan, meta.freq, 0.14, settings.eyewearVolume);
            speakCue(meta.cue, settings.eyewearVolume);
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

    // Bone-Conduction Eyewear Volume Slider
    const eyewearSlider = document.getElementById('eyewear_volume_slider');
    if (eyewearSlider) {
        const updateEyewearDisplay = (value) => {
            settings.eyewearVolume = clampVolume(value);
            const valueEl = document.getElementById('eyewear-volume-value');
            const badgeEl = document.getElementById('eyewear-volume-level');
            if (valueEl) {
                valueEl.textContent = `${settings.eyewearVolume}%`;
            }
            if (badgeEl) {
                badgeEl.textContent = describeVolumeLevel(settings.eyewearVolume);
            }
        };

        eyewearSlider.addEventListener('input', (evt) => {
            updateEyewearDisplay(evt.target.value);
        });

        eyewearSlider.addEventListener('change', (evt) => {
            updateEyewearDisplay(evt.target.value);
            playSpatialTone(0, 523.25, 0.14, settings.eyewearVolume);
        });
    }

    // Pocket Clicker Toggle & Cue Volume Slider
    const clickerToggle = document.getElementById('clicker-enabled-toggle');
    const clickerSlider = document.getElementById('clicker_volume_slider');
    const clickerGroup = document.getElementById('clicker-volume-group');

    const syncClickerEnabledUi = (enabled) => {
        settings.clickerEnabled = enabled;
        const input = document.getElementById('clicker_enabled_input');
        const label = document.getElementById('clicker-enabled-label');
        if (input) {
            input.value = enabled ? '1' : '0';
        }
        if (label) {
            label.textContent = enabled ? 'ON' : 'OFF';
        }
        if (clickerToggle) {
            clickerToggle.setAttribute('aria-pressed', enabled ? 'true' : 'false');
            clickerToggle.classList.toggle('bg-plum', enabled);
            clickerToggle.classList.toggle('bg-ink-muted', !enabled);
        }
        if (clickerGroup) {
            clickerGroup.classList.toggle('opacity-50', !enabled);
        }
        if (clickerSlider) {
            clickerSlider.disabled = !enabled;
        }
    };

    if (clickerToggle) {
        clickerToggle.addEventListener('click', () => {
            const nextState = !settings.clickerEnabled;
            syncClickerEnabledUi(nextState);
            if (nextState) {
                playClickerTone(1, settings.clickerVolume);
            }
        });
    }

    if (clickerSlider) {
        const updateClickerDisplay = (value) => {
            settings.clickerVolume = clampVolume(value);
            const valueEl = document.getElementById('clicker-volume-value');
            if (valueEl) {
                valueEl.textContent = `${settings.clickerVolume}%`;
            }
        };

        clickerSlider.addEventListener('input', (evt) => {
            updateClickerDisplay(evt.target.value);
        });

        clickerSlider.addEventListener('change', (evt) => {
            updateClickerDisplay(evt.target.value);
            if (settings.clickerEnabled) {
                playClickerTone(2, settings.clickerVolume);
            }
        });
    }

    // 03 Active Private Session: waveform animation, timer, spatial zone & pocket clicker sync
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

        const activateZoneSelection = (zone, triggerClickerCue = false) => {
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
            document.querySelectorAll('[data-clicker-zone]').forEach((b) => {
                const active = b.getAttribute('data-clicker-zone') === zone;
                b.classList.toggle('bg-plum', active);
                b.classList.toggle('border-plum-soft', active);
                b.classList.toggle('bg-obsidian-panel', !active);
                b.classList.toggle('border-obsidian-border', !active);
            });
            const meta = dirMeta[zone] || dirMeta.right;
            if (triggerClickerCue && settings.clickerEnabled) {
                playClickerTone(meta.pulses, settings.clickerVolume);
                setTimeout(() => playSpatialTone(meta.pan, meta.freq, 0.16, settings.eyewearVolume), 220);
            } else {
                playSpatialTone(meta.pan, meta.freq, 0.16, settings.eyewearVolume);
            }
        };

        document.querySelectorAll('[data-session-zone]').forEach((btn) => {
            btn.addEventListener('click', () => {
                activateZoneSelection(btn.getAttribute('data-session-zone') || 'right', false);
            });
        });

        document.querySelectorAll('[data-clicker-zone]').forEach((btn) => {
            btn.addEventListener('click', () => {
                activateZoneSelection(btn.getAttribute('data-clicker-zone') || 'right', true);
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

    // 05 Audio Receipt: voice readout synced to eyewearVolume
    const replayReceiptBtn = document.getElementById('replay-receipt-audio-btn');
    if (replayReceiptBtn) {
        replayReceiptBtn.addEventListener('click', () => {
            const amount = replayReceiptBtn.getAttribute('data-amount') || 'Rp 500.000';
            if (settings.eyewearVolume === 0) {
                return;
            }
            playSpatialTone(0, 587.33, 0.14, settings.eyewearVolume);
            setTimeout(() => playSpatialTone(0, 880, 0.2, settings.eyewearVolume), 140);
            speakCue(`Cash withdrawal authorized for ${amount}. Collect your cash from the ATM slot.`, settings.eyewearVolume);
        });
    }
}
