import jsQR from 'jsqr';
import { initTouchToSpeak, speakTts } from './tts';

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

export function speakCue(text, volumePercent = 65, panValue = 0) {
    speakTts(text, clampVolume(volumePercent), panValue);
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
            speakCue(`Authorization complete for ${amount}.`, settings.eyewearVolume);
        });
    }

    initSecretToggles();
    initTouchToSpeak(() => settings.eyewearVolume);
    initUnlinkedRemoteTabs();
    initRemoteQrCameraScanner(settings);
    initRemoteWebAuthn(settings);
    initRemoteDeck(settings, dirMeta);
}

function initSecretToggles() {
    document.querySelectorAll('[data-secret-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const container = btn.closest('[data-secret-field]');
            const input = container?.querySelector('[data-secret-input]');
            if (!input) {
                return;
            }
            const nextVisible = input.type === 'password';
            input.type = nextVisible ? 'text' : 'password';
            btn.setAttribute('aria-pressed', nextVisible ? 'true' : 'false');
            btn.setAttribute('aria-label', nextVisible ? 'Hide input' : 'Show input');
            container.querySelector('[data-eye-closed]')?.classList.toggle('hidden', nextVisible);
            container.querySelector('[data-eye-open]')?.classList.toggle('hidden', !nextVisible);
        });
    });
}

let activeQrStream = null;
let activeQrRaf = null;

function stopQrCameraStream() {
    if (activeQrRaf !== null) {
        cancelAnimationFrame(activeQrRaf);
        activeQrRaf = null;
    }
    if (activeQrStream) {
        activeQrStream.getTracks().forEach((track) => track.stop());
        activeQrStream = null;
    }
    const video = document.getElementById('remote-qr-video');
    if (video) {
        video.srcObject = null;
    }
    document.getElementById('remote-qr-viewport')?.classList.add('hidden');
    document.getElementById('stop-remote-qr-camera-btn')?.classList.add('hidden');
    const openBtn = document.getElementById('open-remote-qr-camera-btn');
    if (openBtn) {
        openBtn.disabled = false;
        openBtn.textContent = 'Open Camera to Scan QR';
    }
}

function initUnlinkedRemoteTabs() {
    const onboarding = document.getElementById('sonic-onboarding-panel');
    if (!onboarding) {
        return;
    }

    const activateTab = (tabName) => {
        if (tabName !== 'qr') {
            stopQrCameraStream();
        }
        onboarding.querySelectorAll('[data-unlinked-tab]').forEach((tab) => {
            const active = tab.getAttribute('data-unlinked-tab') === tabName;
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.classList.toggle('bg-plum', active);
            tab.classList.toggle('text-paper', active);
            tab.classList.toggle('text-ink-muted', !active);
        });
        onboarding.querySelectorAll('[data-unlinked-panel]').forEach((panel) => {
            panel.classList.toggle('hidden', panel.getAttribute('data-unlinked-panel') !== tabName);
        });
    };

    onboarding.querySelectorAll('[data-unlinked-tab]').forEach((tab) => {
        tab.addEventListener('click', () => {
            activateTab(tab.getAttribute('data-unlinked-tab') || 'qr');
        });
    });
}

function initRemoteQrCameraScanner(settings) {
    const onboarding = document.getElementById('sonic-onboarding-panel');
    if (!onboarding) {
        return;
    }

    const openBtn = document.getElementById('open-remote-qr-camera-btn');
    const stopBtn = document.getElementById('stop-remote-qr-camera-btn');
    const viewport = document.getElementById('remote-qr-viewport');
    const video = document.getElementById('remote-qr-video');
    const canvas = document.getElementById('remote-qr-canvas');
    const statusEl = document.getElementById('remote-qr-cam-status');
    const pairingInput = document.getElementById('pairing_code');
    const fileInput = document.getElementById('qr-image-upload');
    const pairUrl = onboarding.getAttribute('data-pair-url') || '/remote/pair-code';
    const remoteCode = onboarding.getAttribute('data-remote-code') || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    let submitting = false;

    const setStatus = (msg) => {
        if (statusEl) {
            statusEl.textContent = msg;
        }
    };

    const submitScannedQr = async (rawPayload) => {
        if (submitting) {
            return;
        }
        const cleaned = String(rawPayload || '').trim();
        const match = cleaned.match(/^(?:banksonic-pair:)?([A-Za-z0-9]{6})$/i);
        if (!match) {
            setStatus(`Unrecognized QR payload. Point camera at Bank SONIC-ZK pairing QR.`);
            return;
        }

        submitting = true;
        stopQrCameraStream();
        const formatted = `banksonic-pair:${match[1].toUpperCase()}`;
        if (pairingInput) {
            pairingInput.value = formatted;
        }
        setStatus(`QR verified (${match[1].toUpperCase()}). Connecting remote ${remoteCode} to your account...`);
        playSpatialTone(0, 659.25, 0.16, settings.eyewearVolume);

        try {
            const res = await fetch(pairUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    pairing_code: formatted,
                    remote_code: remoteCode,
                }),
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                submitting = false;
                setStatus(data.message || 'Pairing code expired or invalid. Generate a fresh QR on Bank SONIC-ZK.');
                return;
            }
            window.location.assign(data.redirect || '/');
        } catch {
            submitting = false;
            setStatus('Network error while connecting to Bank SONIC-ZK.');
        }
    };

    const scanVideoFrame = async (detector) => {
        if (!activeQrStream || !video || !canvas) {
            return;
        }
        if (video.readyState >= 2 && video.videoWidth > 0 && video.videoHeight > 0) {
            if (detector) {
                try {
                    const barcodes = await detector.detect(video);
                    if (barcodes.length > 0 && barcodes[0].rawValue) {
                        await submitScannedQr(barcodes[0].rawValue);
                        return;
                    }
                } catch {
                    // Fall through to canvas jsQR scan.
                }
            }
            const ctx = canvas.getContext('2d', { willReadFrequently: true });
            if (ctx) {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                const decoded = jsQR(imgData.data, imgData.width, imgData.height, { inversionAttempts: 'dontInvert' });
                if (decoded?.data) {
                    await submitScannedQr(decoded.data);
                    return;
                }
            }
        }
        activeQrRaf = requestAnimationFrame(() => scanVideoFrame(detector));
    };

    openBtn?.addEventListener('click', async () => {
        if (!navigator.mediaDevices?.getUserMedia) {
            setStatus('Camera API requires HTTPS (or localhost). Use Upload QR Image or manual pairing code below.');
            return;
        }
        try {
            stopQrCameraStream();
            openBtn.disabled = true;
            openBtn.textContent = 'Starting Camera...';
            activeQrStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' } },
                audio: false,
            });
            if (video) {
                video.srcObject = activeQrStream;
                await video.play();
            }
            viewport?.classList.remove('hidden');
            stopBtn?.classList.remove('hidden');
            openBtn.textContent = 'Scanning Bank QR...';
            setStatus('Point camera at the QR displayed on Bank SONIC-ZK (/remote).');

            let detector = null;
            if ('BarcodeDetector' in window) {
                try {
                    detector = new window.BarcodeDetector({ formats: ['qr_code'] });
                } catch {
                    detector = null;
                }
            }
            activeQrRaf = requestAnimationFrame(() => scanVideoFrame(detector));
        } catch {
            stopQrCameraStream();
            setStatus('Camera permission denied or unavailable. Enter the 6-char pairing code manually or upload QR image.');
        }
    });

    stopBtn?.addEventListener('click', () => {
        stopQrCameraStream();
        setStatus(`Camera stopped. Press Open Camera to Scan QR or enter pairing code manually.`);
    });

    fileInput?.addEventListener('change', (evt) => {
        const file = evt.target?.files?.[0];
        if (!file || !canvas) {
            return;
        }
        const reader = new FileReader();
        reader.onload = () => {
            const img = new Image();
            img.onload = () => {
                const ctx = canvas.getContext('2d', { willReadFrequently: true });
                if (!ctx) {
                    return;
                }
                canvas.width = img.width;
                canvas.height = img.height;
                ctx.drawImage(img, 0, 0);
                const imgData = ctx.getImageData(0, 0, img.width, img.height);
                const decoded = jsQR(imgData.data, imgData.width, imgData.height);
                if (decoded?.data) {
                    submitScannedQr(decoded.data);
                } else {
                    setStatus('No valid QR found in the uploaded image.');
                }
            };
            img.src = String(reader.result || '');
        };
        reader.readAsDataURL(file);
    });
}

function bufferToBase64Url(buffer) {
    const bytes = new Uint8Array(buffer);
    let binary = '';
    bytes.forEach((b) => {
        binary += String.fromCharCode(b);
    });
    return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/g, '');
}

function bufferToBase64(buffer) {
    const bytes = new Uint8Array(buffer);
    let binary = '';
    bytes.forEach((b) => {
        binary += String.fromCharCode(b);
    });
    return btoa(binary);
}

function base64UrlToUint8Array(base64Url) {
    const normalized = String(base64Url).replace(/-/g, '+').replace(/_/g, '/');
    const pad = normalized.length % 4 ? '='.repeat(4 - (normalized.length % 4)) : '';
    const binary = atob(normalized + pad);
    const bytes = new Uint8Array(binary.length);
    for (let i = 0; i < binary.length; i += 1) {
        bytes[i] = binary.charCodeAt(i);
    }
    return bytes;
}

async function detectPlatformFingerprintSupport() {
    if (!window.isSecureContext || !window.PublicKeyCredential) {
        return false;
    }
    if (typeof window.PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable !== 'function') {
        return false;
    }
    try {
        return await window.PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable();
    } catch {
        return false;
    }
}

async function createPlatformFingerprintCredential(challengeUrl, displayName, csrfToken) {
    const res = await fetch(challengeUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({}),
    });
    const data = await res.json();
    if (!res.ok || !data.challenge) {
        throw new Error(data.message || 'Unable to obtain biometric registration challenge.');
    }

    const userId = new Uint8Array(16);
    crypto.getRandomValues(userId);
    const safeName = (displayName || 'SONIC-ZK Remote User').trim();

    const credential = await navigator.credentials.create({
        publicKey: {
            challenge: base64UrlToUint8Array(data.challenge),
            rp: {
                name: 'Bank SONIC-ZK',
                id: window.location.hostname,
            },
            user: {
                id: userId,
                name: safeName,
                displayName: safeName,
            },
            pubKeyCredParams: [
                { type: 'public-key', alg: -7 },
                { type: 'public-key', alg: -257 },
            ],
            authenticatorSelection: {
                authenticatorAttachment: 'platform',
                residentKey: 'preferred',
                userVerification: 'required',
            },
            timeout: data.timeout || 60000,
            attestation: 'none',
        },
    });

    if (!credential || typeof credential.response?.getPublicKey !== 'function') {
        throw new Error('Browser did not return a verifiable platform fingerprint public key.');
    }

    const publicKeyDer = credential.response.getPublicKey();
    if (!publicKeyDer) {
        throw new Error('Unable to export device fingerprint public key.');
    }

    return {
        credentialId: bufferToBase64Url(credential.rawId),
        publicKey: bufferToBase64(publicKeyDer),
        deviceLabel: `${navigator.platform || 'Device'} Fingerprint`,
    };
}

async function initRemoteWebAuthn(settings) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const supported = await detectPlatformFingerprintSupport();

    const badge = document.getElementById('webauthn-support-badge');
    const supportText = document.getElementById('webauthn-support-text');
    const actionsRow = document.getElementById('webauthn-actions-row');
    const enrollStatus = document.getElementById('webauthn-enroll-status');
    const enrollRegisterBtn = document.getElementById('webauthn-enroll-register-btn');
    const deckEnrollBtn = document.getElementById('remote-enroll-fingerprint-btn');

    if (badge && supportText) {
        if (supported) {
            badge.textContent = 'Fingerprint Supported';
            badge.className = 'border border-plum/30 bg-lavender px-2 py-0.5 font-mono text-[10px] text-plum uppercase';
            supportText.textContent = 'This device supports fingerprint biometrics. Optionally enroll a new fingerprint or sign in with one already registered on this device.';
            actionsRow?.classList.remove('hidden');
            actionsRow?.classList.add('flex');
            document.querySelectorAll('[data-webauthn-supported-only]').forEach((el) => el.classList.remove('hidden'));
        } else {
            badge.textContent = 'Not Supported Here';
            badge.className = 'border border-hairline bg-paper px-2 py-0.5 font-mono text-[10px] text-ink-muted uppercase';
            supportText.textContent = 'Platform fingerprint hardware is unavailable on this browser/context. Register or sign in cleanly using Name and 6-digit PIN.';
        }
    }

    if (deckEnrollBtn && supported) {
        deckEnrollBtn.classList.remove('hidden');
        deckEnrollBtn.addEventListener('click', async () => {
            const deck = document.getElementById('sonic-remote-deck');
            const challengeUrl = deck?.getAttribute('data-challenge-url') || '/remote/biometrics/challenge';
            const enrollUrl = deck?.getAttribute('data-enroll-url') || '/remote/biometrics/enroll';
            const label = deckEnrollBtn.getAttribute('data-user-label') || 'SONIC-ZK Customer';
            const countEl = document.getElementById('remote-fingerprint-count');
            const statusOut = document.getElementById('remote-paddle-status');

            try {
                deckEnrollBtn.disabled = true;
                deckEnrollBtn.textContent = 'Touch Sensor...';
                const fp = await createPlatformFingerprintCredential(challengeUrl, label, csrfToken);
                const res = await fetch(enrollUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        credential_id: fp.credentialId,
                        public_key: fp.publicKey,
                        device_label: fp.deviceLabel,
                    }),
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    throw new Error(data.message || 'Could not enroll fingerprint.');
                }
                const nextCount = data.state?.bank_snapshot?.user?.fingerprint_count ?? ((Number(countEl?.getAttribute('data-count') || 0)) + 1);
                if (countEl) {
                    countEl.setAttribute('data-count', String(nextCount));
                    countEl.textContent = `Biometrics: ${nextCount}`;
                }
                if (statusOut) {
                    statusOut.textContent = 'DEVICE FINGERPRINT ENROLLED';
                }
                deckEnrollBtn.textContent = '✓ Fingerprint Added';
                playSpatialTone(0, 783.99, 0.16, settings.eyewearVolume);
            } catch (err) {
                deckEnrollBtn.textContent = '+ Enroll Fingerprint';
                if (statusOut) {
                    statusOut.textContent = err?.message || 'Fingerprint enrollment cancelled';
                }
            } finally {
                deckEnrollBtn.disabled = false;
            }
        });
    }

    const onboarding = document.getElementById('sonic-onboarding-panel');
    if (!onboarding || !supported) {
        return;
    }

    const challengeUrl = onboarding.getAttribute('data-challenge-url') || '/remote/biometrics/challenge';
    const verifyUrl = onboarding.getAttribute('data-verify-url') || '/remote/biometrics/verify';
    const remoteCode = onboarding.getAttribute('data-remote-code') || '';

    const setBiometricMessage = (msg, isError = false) => {
        if (!enrollStatus) {
            return;
        }
        enrollStatus.textContent = msg;
        enrollStatus.classList.remove('hidden', 'text-plum', 'text-terracotta');
        enrollStatus.classList.add(isError ? 'text-terracotta' : 'text-plum');
    };

    enrollRegisterBtn?.addEventListener('click', async () => {
        const nameInput = document.getElementById('register_name');
        const displayName = (nameInput?.value || '').trim() || `SONIC-ZK ${remoteCode}`;
        try {
            enrollRegisterBtn.disabled = true;
            setBiometricMessage('Prompting device fingerprint sensor...');
            const fp = await createPlatformFingerprintCredential(challengeUrl, displayName, csrfToken);
            document.getElementById('register_fp_credential_id').value = fp.credentialId;
            document.getElementById('register_fp_public_key').value = fp.publicKey;
            document.getElementById('register_fp_device_label').value = fp.deviceLabel;
            enrollRegisterBtn.textContent = '✓ Fingerprint Captured';
            setBiometricMessage('New device fingerprint captured. Submit the form below to register & enter your account.');
            playSpatialTone(0, 740, 0.15, settings.eyewearVolume);
        } catch (err) {
            setBiometricMessage(err?.message || 'Fingerprint capture cancelled — you can still register with Name + PIN.', true);
        } finally {
            enrollRegisterBtn.disabled = false;
        }
    });

    document.querySelectorAll('[data-webauthn-signin-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', async () => {
            const emailVal = (document.getElementById('signin_email')?.value || document.getElementById('register_email')?.value || '').trim();
            try {
                trigger.disabled = true;
                setBiometricMessage('Requesting registered device fingerprint...');
                const challengeRes = await fetch(challengeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        email: emailVal || null,
                        remote_code: remoteCode,
                    }),
                });
                const challengeData = await challengeRes.json();
                if (!challengeRes.ok || !challengeData.challenge) {
                    throw new Error(challengeData.message || 'Unable to start fingerprint sign-in.');
                }

                const allowCredentials = (challengeData.allow_credentials || []).map((item) => ({
                    type: 'public-key',
                    id: base64UrlToUint8Array(item.id),
                }));

                const assertion = await navigator.credentials.get({
                    publicKey: {
                        challenge: base64UrlToUint8Array(challengeData.challenge),
                        timeout: challengeData.timeout || 60000,
                        rpId: window.location.hostname,
                        userVerification: 'required',
                        ...(allowCredentials.length > 0 ? { allowCredentials } : {}),
                    },
                });

                if (!assertion || !assertion.response) {
                    throw new Error('No fingerprint assertion returned by device.');
                }

                const verifyRes = await fetch(verifyUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        challenge: challengeData.challenge,
                        credential_id: bufferToBase64Url(assertion.rawId),
                        client_data_json: bufferToBase64Url(assertion.response.clientDataJSON),
                        authenticator_data: bufferToBase64Url(assertion.response.authenticatorData),
                        signature: bufferToBase64Url(assertion.response.signature),
                        remote_code: remoteCode,
                    }),
                });
                const verifyData = await verifyRes.json();
                if (!verifyRes.ok || !verifyData.ok) {
                    throw new Error(verifyData.message || 'Registered fingerprint did not match any Bank SONIC-ZK account.');
                }

                playSpatialTone(0, 880, 0.16, settings.eyewearVolume);
                window.location.assign(verifyData.redirect || '/');
            } catch (err) {
                setBiometricMessage(err?.message || 'Fingerprint verification cancelled or not registered.', true);
            } finally {
                trigger.disabled = false;
            }
        });
    });
}

function initRemoteDeck(settings, dirMeta) {
    const deck = document.getElementById('sonic-remote-deck');
    if (!deck) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const commandUrl = deck.getAttribute('data-command-url') || '/remote/command';
    const paddleStatus = document.getElementById('remote-paddle-status');
    const remoteZoneInput = document.getElementById('remote_zone_input');
    const sessionZoneInput = document.getElementById('session_zone_input');
    const recipientNameEl = document.getElementById('remote-recipient-name');
    const recipientMetaEl = document.getElementById('remote-recipient-meta');
    const recipientIdInput = document.getElementById('remote_recipient_id_input');

    const postCommand = async (payload) => {
        try {
            const res = await fetch(commandUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok) {
                if (paddleStatus && data?.message) {
                    paddleStatus.textContent = data.message;
                }
                return null;
            }
            if (data?.state?.bank_snapshot) {
                renderLiveBankPreview(data.state.bank_snapshot);
                syncRemoteDeckAtm(data.state.bank_snapshot);
            }
            return data;
        } catch {
            return null;
        }
    };

    initBankPreview(postCommand);

    const activateMode = (mode) => {
        deck.querySelectorAll('[data-remote-mode-btn]').forEach((btn) => {
            const active = btn.getAttribute('data-remote-mode-btn') === mode;
            btn.classList.toggle('bg-plum', active);
            btn.classList.toggle('text-paper', active);
            btn.classList.toggle('text-paper/65', !active);
        });
        deck.querySelectorAll('[data-remote-panel]').forEach((panel) => {
            panel.classList.toggle('hidden', panel.getAttribute('data-remote-panel') !== mode);
        });
        postCommand({ action: 'mode', mode });
    };

    deck.querySelectorAll('[data-remote-mode-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            activateMode(btn.getAttribute('data-remote-mode-btn') || 'transfer');
        });
    });

    const selectPaddle = (zone) => {
        if (remoteZoneInput) {
            remoteZoneInput.value = zone;
        }
        if (sessionZoneInput) {
            sessionZoneInput.value = zone;
        }
        deck.querySelectorAll('[data-remote-slot]').forEach((slot) => {
            const active = slot.getAttribute('data-remote-slot') === zone;
            slot.classList.toggle('border-plum-soft', active);
            slot.classList.toggle('bg-plum/70', active);
            slot.classList.toggle('border-obsidian-border', !active);
            slot.classList.toggle('bg-obsidian-panel', !active);
        });
        deck.querySelectorAll('[data-remote-paddle]').forEach((paddle) => {
            const active = paddle.getAttribute('data-remote-paddle') === zone;
            paddle.classList.toggle('border-plum-soft', active);
            paddle.classList.toggle('bg-plum', active);
            paddle.classList.toggle('text-paper', active);
            paddle.classList.toggle('border-obsidian-border', !active);
            paddle.classList.toggle('bg-obsidian-panel', !active);
            paddle.classList.toggle('text-paper/85', !active);
        });

        const meta = dirMeta[zone] || dirMeta.center;
        if (settings.clickerEnabled) {
            playClickerTone(meta.pulses, settings.clickerVolume);
            setTimeout(() => playSpatialTone(meta.pan, meta.freq, 0.14, settings.eyewearVolume), 180);
        } else {
            playSpatialTone(meta.pan, meta.freq, 0.14, settings.eyewearVolume);
        }

        const labelMap = { left: 'KIRI', center: 'TENGAH', right: 'KANAN' };
        if (paddleStatus) {
            paddleStatus.textContent = `SYNCING ATM ${labelMap[zone] || 'TENGAH'}...`;
        }

        postCommand({ action: zone });
    };

    document.getElementById('remote-atm-reset-btn')?.addEventListener('click', () => {
        postCommand({ action: 'reset_atm' });
    });

    document.querySelectorAll('[data-preview-atm-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            selectPaddle(btn.getAttribute('data-preview-atm-btn') || 'center');
        });
    });

    deck.querySelectorAll('[data-remote-paddle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            selectPaddle(btn.getAttribute('data-remote-paddle') || 'center');
        });
    });

    deck.querySelectorAll('[data-remote-recipient-step]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const action = btn.getAttribute('data-remote-recipient-step') || 'next_recipient';
            const data = await postCommand({ action });
            if (data?.state?.bank_snapshot?.recipients) {
                const list = data.state.bank_snapshot.recipients;
                if (list.length > 0) {
                    const idx = (data.state.selected_recipient_index || 0) % list.length;
                    const chosen = list[idx];
                    if (recipientNameEl) {
                        recipientNameEl.textContent = chosen.account_holder_name;
                    }
                    if (recipientMetaEl) {
                        recipientMetaEl.textContent = `${chosen.bank_code} · ${chosen.formatted_number}`;
                    }
                    if (recipientIdInput) {
                        recipientIdInput.value = String(chosen.id);
                    }
                    playSpatialTone(action === 'prev_recipient' ? -0.6 : 0.6, 540, 0.1, settings.eyewearVolume);
                }
            }
        });
    });

    document.addEventListener('keydown', (evt) => {
        const tag = evt.target?.tagName?.toLowerCase();
        if (tag === 'input' || tag === 'textarea' || tag === 'select' || tag === 'button') {
            return;
        }
        if (evt.key === 'ArrowLeft') {
            evt.preventDefault();
            selectPaddle('left');
        } else if (evt.key === 'ArrowRight') {
            evt.preventDefault();
            selectPaddle('right');
        } else if (evt.key === 'ArrowDown' || evt.key === 'ArrowUp') {
            evt.preventDefault();
            selectPaddle('center');
        }
    });
}

function syncRemoteDeckAtm(snapshot) {
    const deck = document.getElementById('sonic-remote-deck');
    const atm = snapshot?.atm;
    if (!deck || !atm) {
        return;
    }

    const prevScreen = deck.getAttribute('data-atm-screen') || '';
    if (atm.screen) {
        deck.setAttribute('data-atm-screen', atm.screen);
    }

    const titleEl = document.getElementById('remote-atm-title');
    const tagEl = document.getElementById('remote-atm-tag');
    const promptEl = document.getElementById('remote-atm-prompt');
    const paddleStatus = document.getElementById('remote-paddle-status');
    const isProcessing = atm.screen === 'withdraw_processing';

    if (titleEl) {
        titleEl.textContent = atm.title || '';
    }
    if (tagEl) {
        tagEl.textContent = atm.status_tag || '';
    }
    if (promptEl) {
        promptEl.textContent = atm.prompt || '';
    }
    if (paddleStatus) {
        paddleStatus.textContent = isProcessing ? 'MOHON MENUNGGU · MEMPROSES...' : `ATM: ${atm.status_tag || 'MENU UTAMA'}`;
    }

    if (prevScreen !== '' && prevScreen !== atm.screen && atm.prompt) {
        const vol = Number(document.body?.dataset?.eyewearVolume ?? 65);
        speakTts(atm.prompt, vol, 0);
    }

    ['left', 'center', 'right'].forEach((dir) => {
        const cfg = atm.buttons?.[dir];
        const btn = deck.querySelector(`[data-remote-paddle="${dir}"]`);
        if (btn) {
            btn.disabled = isProcessing;
        }
        const hint = deck.querySelector(`[data-remote-paddle-hint="${dir}"]`);
        const label = deck.querySelector(`[data-remote-paddle-label="${dir}"]`);
        if (cfg) {
            if (hint) {
                hint.textContent = cfg.hint || '';
            }
            if (label) {
                label.textContent = cfg.label || '';
            }
        }
    });
}

function renderLiveBankPreview(snapshot) {
    const panel = document.getElementById('sonic-bank-preview-panel');
    if (!panel || !snapshot || !snapshot.user) {
        return;
    }

    syncRemoteDeckAtm(snapshot);

    const user = snapshot.user || {};
    const device = snapshot.device || {};
    const atm = snapshot.atm || {};
    const accounts = Array.isArray(snapshot.accounts) ? snapshot.accounts : [];
    const pending = Array.isArray(snapshot.pending_transfers) ? snapshot.pending_transfers : [];
    const recent = Array.isArray(snapshot.recent_transfers) ? snapshot.recent_transfers : [];
    const recentLedger = Array.isArray(snapshot.recent_ledger) ? snapshot.recent_ledger : [];
    const shielded = Boolean(user.privacy_shield);

    const deckBalanceEl = document.getElementById('remote-live-balance');
    if (deckBalanceEl && user.formatted_total_balance) {
        deckBalanceEl.textContent = user.formatted_total_balance;
    }

    const totalEl = document.getElementById('preview-total-balance');
    if (totalEl && user.formatted_total_balance) {
        totalEl.textContent = user.formatted_total_balance;
    }

    const atmTitleEl = document.getElementById('preview-atm-title');
    if (atmTitleEl && atm.title) {
        atmTitleEl.textContent = atm.title;
    }
    const atmPromptEl = document.getElementById('preview-atm-prompt');
    if (atmPromptEl && atm.prompt) {
        atmPromptEl.textContent = atm.prompt;
    }
    ['left', 'center', 'right'].forEach((dir) => {
        const cfg = atm.buttons?.[dir];
        const btn = panel.querySelector(`[data-preview-atm-btn="${dir}"]`);
        if (btn) {
            btn.disabled = atm.screen === 'withdraw_processing';
        }
        const hintEl = panel.querySelector(`[data-preview-atm-hint="${dir}"]`);
        const labelEl = panel.querySelector(`[data-preview-atm-label="${dir}"]`);
        if (cfg) {
            if (hintEl) {
                hintEl.textContent = cfg.hint || '';
            }
            if (labelEl) {
                labelEl.textContent = cfg.label || '';
            }
        }
    });

    const headerEl = document.getElementById('preview-user-header');
    if (headerEl) {
        headerEl.textContent = `${user.name || 'Connected Customer'} · ${user.customer_code || ''}`;
    }

    const shieldEl = document.getElementById('preview-shield-badge');
    if (shieldEl) {
        shieldEl.textContent = shielded ? 'Shield Hidden' : 'Balance Visible';
        shieldEl.className = shielded
            ? 'border px-2 py-0.5 border-plum bg-plum text-paper'
            : 'border px-2 py-0.5 border-hairline bg-paper text-ink-muted';
    }

    const countEl = document.getElementById('preview-accounts-count');
    if (countEl) {
        countEl.textContent = `Across ${accounts.length} connected Bank SONIC-ZK ${accounts.length === 1 ? 'account' : 'accounts'}.`;
    }

    const cmdEl = document.getElementById('preview-device-command');
    if (cmdEl && device.last_command) {
        cmdEl.textContent = device.last_command;
    }

    const nullifierEl = document.getElementById('preview-nullifier');
    if (nullifierEl && snapshot.latest_nullifier) {
        nullifierEl.textContent = snapshot.latest_nullifier;
    }

    const activeDir = user.spatial_direction || 'center';
    panel.querySelectorAll('[data-preview-zone]').forEach((slot) => {
        const active = slot.getAttribute('data-preview-zone') === activeDir;
        slot.className = active
            ? 'border p-2.5 text-center transition-colors disabled:opacity-50 border-plum bg-lavender text-plum'
            : 'border p-2.5 text-center transition-colors disabled:opacity-50 border-hairline bg-alabaster text-ink-muted hover:border-plum hover:text-plum';
    });

    const accountsList = document.getElementById('preview-accounts-list');
    if (accountsList) {
        accountsList.textContent = '';
        accounts.forEach((acc) => {
            const card = document.createElement('div');
            card.className = 'border border-hairline bg-paper p-4';

            const top = document.createElement('div');
            top.className = 'flex items-center justify-between gap-2';
            const title = document.createElement('span');
            title.className = 'text-xs font-semibold text-ink';
            title.textContent = acc.account_name || 'Bank Account';
            top.appendChild(title);
            if (acc.is_primary) {
                const badge = document.createElement('span');
                badge.className = 'bg-lavender px-1.5 py-0.5 font-mono text-[9px] text-plum uppercase';
                badge.textContent = 'Primary';
                top.appendChild(badge);
            }

            const num = document.createElement('p');
            num.className = 'mt-1 font-mono text-[11px] text-ink-muted';
            num.textContent = acc.formatted_number || '';

            const bal = document.createElement('p');
            bal.className = 'mt-2 font-mono text-sm font-semibold text-ink sonic-tabular';
            bal.textContent = acc.formatted_balance || '';

            card.append(top, num, bal);
            accountsList.appendChild(card);
        });
    }

    const transfersList = document.getElementById('preview-transfers-list');
    if (transfersList) {
        transfersList.textContent = '';
        if (recentLedger.length > 0) {
            recentLedger.slice(0, 5).forEach((entry) => {
                const row = document.createElement('div');
                row.className = 'py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs';

                const left = document.createElement('div');
                const title = document.createElement('p');
                title.className = 'font-medium text-ink';
                title.textContent = `${entry.counterparty_name || 'Entry'} `;
                const cat = document.createElement('span');
                cat.className = 'font-mono text-[10px] text-ink-muted';
                cat.textContent = `· ${entry.category_label || ''}`;
                title.appendChild(cat);

                const meta = document.createElement('p');
                meta.className = 'font-mono text-[10px] text-ink-muted';
                meta.textContent = `${entry.occurred_at_human || ''} · ${entry.reference_code || ''}`;
                left.append(title, meta);

                const right = document.createElement('div');
                right.className = 'text-right';
                const amt = document.createElement('p');
                amt.className = `font-mono text-xs font-semibold sonic-tabular ${entry.direction === 'credit' ? 'text-plum' : 'text-terracotta'}`;
                amt.textContent = entry.formatted_signed_amount || '';
                const bal = document.createElement('span');
                bal.className = 'font-mono text-[10px] text-ink-muted';
                bal.textContent = `Bal ${entry.balance_after_formatted || ''}`;
                right.append(amt, bal);

                row.append(left, right);
                transfersList.appendChild(row);
            });
        } else {
            const combined = [...pending, ...recent].slice(0, 5);
            if (combined.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'py-3 text-xs text-ink-muted';
                empty.textContent = 'No recent transfers on this account yet. Stage a transfer or withdraw via ATM!';
                transfersList.appendChild(empty);
            } else {
                combined.forEach((tx) => {
                    const isPending = tx.status === 'pending_authorization';
                    const row = document.createElement('div');
                    row.className = 'py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs';

                    const left = document.createElement('div');
                    const recip = document.createElement('p');
                    recip.className = 'font-medium text-ink';
                    recip.textContent = `${tx.recipient_name || 'Recipient'} `;
                    const bank = document.createElement('span');
                    bank.className = 'font-mono text-[10px] text-ink-muted';
                    bank.textContent = `· ${tx.recipient_bank_code || 'SONIC'}`;
                    recip.appendChild(bank);

                    const ref = document.createElement('p');
                    ref.className = 'font-mono text-[10px] text-ink-muted';
                    ref.textContent = tx.nullifier ? `${tx.reference_code || ''} · ZKP ${tx.nullifier}` : (tx.reference_code || '');
                    left.append(recip, ref);

                    const right = document.createElement('div');
                    right.className = 'text-right';
                    const amt = document.createElement('p');
                    amt.className = 'font-mono text-xs font-semibold text-ink sonic-tabular';
                    amt.textContent = tx.formatted_amount || '';
                    const tag = document.createElement('span');
                    tag.className = `inline-block font-mono text-[9px] uppercase px-1.5 py-0.5 ${isPending ? 'bg-obsidian text-plum-soft' : 'bg-lavender text-plum'}`;
                    tag.textContent = isPending ? 'Pending PIN' : 'Settled';
                    right.append(amt, tag);

                    row.append(left, right);
                    transfersList.appendChild(row);
                });
            }
        }
    }

    const syncLabel = document.getElementById('preview-sync-time');
    if (syncLabel) {
        const now = new Date();
        const hh = String(now.getHours()).padStart(2, '0');
        const mm = String(now.getMinutes()).padStart(2, '0');
        const ss = String(now.getSeconds()).padStart(2, '0');
        syncLabel.textContent = `SYNCED ${hh}:${mm}:${ss}`;
    }
}

function initBankPreview() {
    const panel = document.getElementById('sonic-bank-preview-panel');
    if (!panel) {
        return;
    }

    const snapshotUrl = panel.getAttribute('data-snapshot-url') || '/remote/snapshot';
    const openBankUrl = panel.getAttribute('data-open-bank-url') || '/remote/open-bank';
    const syncBtn = document.getElementById('preview-sync-btn');
    const iframe = document.getElementById('bank-live-iframe');
    const iframeStatus = document.getElementById('bank-iframe-status');
    let iframeLoadedOnce = false;

    const refreshSnapshot = async () => {
        try {
            const res = await fetch(snapshotUrl, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) {
                return null;
            }
            const data = await res.json();
            if (data?.snapshot) {
                renderLiveBankPreview(data.snapshot);
                return data.snapshot;
            }
        } catch {
            // Silently ignore transient poll failure.
        }
        return null;
    };

    const loadBankIframe = async (target = 'dashboard') => {
        if (!iframe) {
            return;
        }
        if (iframeStatus) {
            iframeStatus.textContent = `Auto-signing into Bank SONIC-ZK (${target})...`;
        }
        try {
            const res = await fetch(`${openBankUrl}?target=${encodeURIComponent(target)}`, {
                headers: { Accept: 'application/json' },
            });
            const data = await res.json();
            if (!res.ok || !data.url) {
                if (iframeStatus) {
                    iframeStatus.textContent = data.message || 'Unable to authorize embedded bank session.';
                }
                return;
            }
            iframe.src = data.url;
            iframeLoadedOnce = true;
            if (iframeStatus) {
                iframeStatus.textContent = `Live embedded Bank SONIC-ZK (${target}) active`;
            }
        } catch {
            if (iframeStatus) {
                iframeStatus.textContent = 'Network error loading live Bank SONIC-ZK frame.';
            }
        }
    };

    syncBtn?.addEventListener('click', async () => {
        const snap = await refreshSnapshot();
        if (snap) {
            scheduleNextPoll(snap?.atm?.screen || 'menu');
        }
    });

    panel.querySelectorAll('[data-bank-preview-tab]').forEach((tab) => {
        tab.addEventListener('click', () => {
            const mode = tab.getAttribute('data-bank-preview-tab') || 'overview';
            panel.querySelectorAll('[data-bank-preview-tab]').forEach((b) => {
                const active = b.getAttribute('data-bank-preview-tab') === mode;
                b.setAttribute('aria-selected', active ? 'true' : 'false');
                b.classList.toggle('bg-plum', active);
                b.classList.toggle('text-paper', active);
                b.classList.toggle('text-ink-muted', !active);
            });
            panel.querySelectorAll('[data-bank-preview-panel]').forEach((p) => {
                p.classList.toggle('hidden', p.getAttribute('data-bank-preview-panel') !== mode);
            });
            if (mode === 'iframe' && !iframeLoadedOnce) {
                loadBankIframe('dashboard');
            }
        });
    });

    panel.querySelectorAll('[data-bank-iframe-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            loadBankIframe(btn.getAttribute('data-bank-iframe-target') || 'dashboard');
        });
    });

    let pollHandle = null;

    const scheduleNextPoll = (screen) => {
        if (pollHandle !== null) {
            clearTimeout(pollHandle);
        }
        const intervalMs = screen === 'withdraw_processing' ? 650 : 2500;
        pollHandle = setTimeout(async () => {
            if (!document.hidden) {
                const snap = await refreshSnapshot();
                scheduleNextPoll(snap?.atm?.screen || 'menu');
            } else {
                scheduleNextPoll('menu');
            }
        }, intervalMs);
    };

    scheduleNextPoll('menu');
}
