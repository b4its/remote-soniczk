const MODEL_URL = 'https://huggingface.co/rhasspy/piper-voices/resolve/main/id/id_ID/news_tts/medium/id_ID-news_tts-medium.onnx';
const CONFIG_URL = 'https://huggingface.co/rhasspy/piper-voices/resolve/main/id/id_ID/news_tts/medium/id_ID-news_tts-medium.onnx.json';
const ORT_SCRIPT_URL = 'https://cdn.jsdelivr.net/npm/onnxruntime-web@1.18.0/dist/ort.min.js';
const ORT_WASM_BASE = 'https://cdn.jsdelivr.net/npm/onnxruntime-web@1.18.0/dist/';
const PHONEMIZE_SCRIPT_URL = 'https://cdn.jsdelivr.net/npm/@diffusionstudio/piper-wasm@1.0.0/build/piper_phonemize.js';
const PHONEMIZE_BASE = 'https://cdn.jsdelivr.net/npm/@diffusionstudio/piper-wasm@1.0.0/build/piper_phonemize';

let runtimePromise = null;
let sessionPromise = null;
let inferenceQueue = Promise.resolve();

function injectClassicScript(src) {
    return new Promise((resolve, reject) => {
        const existing = document.querySelector(`script[src="${src}"]`);
        if (existing) {
            if (existing.getAttribute('data-loaded') === '1') {
                resolve();
                return;
            }
            existing.addEventListener('load', () => resolve(), { once: true });
            existing.addEventListener('error', () => reject(new Error(`Failed to load ${src}`)), { once: true });
            return;
        }
        const script = document.createElement('script');
        script.src = src;
        script.async = true;
        script.crossOrigin = 'anonymous';
        script.addEventListener('load', () => {
            script.setAttribute('data-loaded', '1');
            resolve();
        }, { once: true });
        script.addEventListener('error', () => reject(new Error(`Failed to load ${src}`)), { once: true });
        document.head.appendChild(script);
    });
}

async function readOpfsFile(filename) {
    try {
        if (!navigator.storage?.getDirectory) {
            return null;
        }
        const root = await navigator.storage.getDirectory();
        const dir = await root.getDirectoryHandle('piper-id', { create: true });
        const handle = await dir.getFileHandle(filename);
        const file = await handle.getFile();
        return await file.arrayBuffer();
    } catch {
        return null;
    }
}

async function writeOpfsFile(filename, buffer) {
    try {
        if (!navigator.storage?.getDirectory) {
            return;
        }
        const root = await navigator.storage.getDirectory();
        const dir = await root.getDirectoryHandle('piper-id', { create: true });
        const handle = await dir.getFileHandle(filename, { create: true });
        const writable = await handle.createWritable();
        await writable.write(buffer);
        await writable.close();
    } catch {
        // Ignore OPFS quota/incognito restrictions silently.
    }
}

async function fetchCachedAsset(url, filename) {
    const cached = await readOpfsFile(filename);
    if (cached && cached.byteLength > 0) {
        return cached;
    }
    const res = await fetch(url);
    if (!res.ok) {
        throw new Error(`HTTP ${res.status} fetching ${filename}`);
    }
    const buffer = await res.arrayBuffer();
    writeOpfsFile(filename, buffer);
    return buffer;
}

function encodeWavBlob(samples, sampleRate) {
    const length = samples.length;
    const headerBytes = 44;
    const view = new DataView(new ArrayBuffer(headerBytes + length * 2));

    view.setUint32(0, 1179011410, true); // RIFF
    view.setUint32(4, view.byteLength - 8, true);
    view.setUint32(8, 1163280727, true); // WAVE
    view.setUint32(12, 544501094, true); // fmt 
    view.setUint32(16, 16, true);
    view.setUint16(20, 1, true);
    view.setUint16(22, 1, true);
    view.setUint32(24, sampleRate, true);
    view.setUint32(28, sampleRate * 2, true);
    view.setUint16(32, 2, true);
    view.setUint16(34, 16, true);
    view.setUint32(36, 1635017060, true); // data
    view.setUint32(40, length * 2, true);

    let offset = headerBytes;
    for (let i = 0; i < length; i += 1) {
        const s = Math.max(-1, Math.min(1, samples[i]));
        view.setInt16(offset, s < 0 ? s * 32768 : s * 32767, true);
        offset += 2;
    }

    return new Blob([view.buffer], { type: 'audio/wav' });
}

async function ensureRuntimesLoaded() {
    if (!runtimePromise) {
        runtimePromise = (async () => {
            await injectClassicScript(ORT_SCRIPT_URL);
            await injectClassicScript(PHONEMIZE_SCRIPT_URL);
            if (!window.ort || typeof window.createPiperPhonemize !== 'function') {
                throw new Error('Piper WebAssembly runtime unavailable.');
            }
            window.ort.env.wasm.wasmPaths = ORT_WASM_BASE;
            window.ort.env.wasm.numThreads = 1;
        })().catch((err) => {
            runtimePromise = null;
            throw err;
        });
    }
    return runtimePromise;
}

async function ensureModelLoaded() {
    if (!sessionPromise) {
        sessionPromise = (async () => {
            await ensureRuntimesLoaded();
            const [configBuf, modelBuf] = await Promise.all([
                fetchCachedAsset(CONFIG_URL, 'id_ID-news_tts-medium.onnx.json'),
                fetchCachedAsset(MODEL_URL, 'id_ID-news_tts-medium.onnx'),
            ]);
            const config = JSON.parse(new TextDecoder().decode(configBuf));
            const session = await window.ort.InferenceSession.create(modelBuf);
            return { config, session };
        })().catch((err) => {
            sessionPromise = null;
            throw err;
        });
    }
    return sessionPromise;
}

async function phonemizeIndonesian(text, espeakVoice = 'id') {
    await ensureRuntimesLoaded();
    return new Promise((resolve, reject) => {
        let resolved = false;
        window.createPiperPhonemize({
            print: (line) => {
                if (resolved) {
                    return;
                }
                try {
                    const parsed = JSON.parse(line);
                    if (Array.isArray(parsed?.phoneme_ids)) {
                        resolved = true;
                        resolve(parsed.phoneme_ids);
                    }
                } catch {
                    // Ignore diagnostic stdout lines.
                }
            },
            printErr: (errLine) => {
                if (!resolved && String(errLine || '').toLowerCase().includes('error')) {
                    resolved = true;
                    reject(new Error(String(errLine)));
                }
            },
            locateFile: (file) => {
                if (file.endsWith('.wasm')) {
                    return `${PHONEMIZE_BASE}.wasm`;
                }
                if (file.endsWith('.data')) {
                    return `${PHONEMIZE_BASE}.data`;
                }
                return file;
            },
        }).then((mod) => {
            mod.callMain([
                '-l',
                espeakVoice,
                '--input',
                JSON.stringify([{ text }]),
                '--espeak_data',
                '/espeak-ng-data',
            ]);
        }).catch(reject);
    });
}

export function warmUpPiperIndonesian() {
    ensureModelLoaded().catch(() => {});
}

export function synthesizePiperIndonesian(text) {
    const clean = String(text || '').trim();
    if (!clean) {
        return Promise.resolve(null);
    }

    const task = inferenceQueue.then(async () => {
        const { config, session } = await ensureModelLoaded();
        const ort = window.ort;
        const phonemeIds = await phonemizeIndonesian(clean, config?.espeak?.voice || 'id');
        if (!Array.isArray(phonemeIds) || phonemeIds.length === 0) {
            return null;
        }

        const inputIds = BigInt64Array.from(phonemeIds.map((id) => BigInt(id)));
        const lengths = BigInt64Array.from([BigInt(phonemeIds.length)]);
        const noiseScale = config?.inference?.noise_scale ?? 0.5;
        const lengthScale = config?.inference?.length_scale ?? 1.0;
        const noiseW = config?.inference?.noise_w ?? 0.333;

        const feeds = {
            input: new ort.Tensor('int64', inputIds, [1, phonemeIds.length]),
            input_lengths: new ort.Tensor('int64', lengths, [1]),
            scales: new ort.Tensor('float32', Float32Array.from([noiseScale, lengthScale, noiseW]), [3]),
        };

        if (config?.speaker_id_map && Object.keys(config.speaker_id_map).length > 0) {
            feeds.sid = new ort.Tensor('int64', BigInt64Array.from([0n]), [1]);
        }

        const outputs = await session.run(feeds);
        const rawSamples = outputs?.output?.data;
        if (!rawSamples) {
            return null;
        }

        return encodeWavBlob(rawSamples, config?.audio?.sample_rate || 22050);
    });

    inferenceQueue = task.catch(() => null);
    return task;
}
