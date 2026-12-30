<?php

declare(strict_types=1);

namespace App\Support;

use App\Exceptions\BankBridgeException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * HTTP client bridging the soniczk remote controller with the Bank SONIC-ZK API.
 */
final class BankSonicBridge
{
    /**
     * Pre-seeded test accounts shared with Bank SONIC-ZK for one-click remote QA.
     *
     * @var array<string, array{key: string, name: string, customer_code: string, email: string, password: string, pin: string}>
     */
    public const array QUICK_TEST_ACCOUNTS = [
        'raka' => [
            'key' => 'raka',
            'name' => 'Raka Pratama',
            'customer_code' => 'SNK-88401',
            'email' => 'raka@banksonic.test',
            'password' => 'password',
            'pin' => '123456',
        ],
        'siti' => [
            'key' => 'siti',
            'name' => 'Siti Nurhaliza',
            'customer_code' => 'SNK-88402',
            'email' => 'siti@banksonic.test',
            'password' => 'password',
            'pin' => '123456',
        ],
        'andi' => [
            'key' => 'andi',
            'name' => 'Andi Wijaya',
            'customer_code' => 'SNK-88403',
            'email' => 'andi@banksonic.test',
            'password' => 'password',
            'pin' => '123456',
        ],
    ];

    public function baseUrl(): string
    {
        return rtrim((string) config('services.banksonic.url', 'http://172.17.0.1:16925'), '/');
    }

    public function publicUrl(): string
    {
        return rtrim((string) config('services.banksonic.public_url', 'http://localhost:16925'), '/');
    }

    /**
     * @return array{token: string, snapshot: array<string, mixed>}
     */
    public function pairWithCode(string $code, string $deviceName = 'SONIC-ZK Remote', ?string $remoteCode = null): array
    {
        $payload = [
            'pairing_code' => trim($code),
            'device_name' => $deviceName,
        ];
        if ($remoteCode !== null && trim($remoteCode) !== '') {
            $payload['remote_code'] = strtoupper(trim($remoteCode));
        }

        $data = $this->post('/api/remote/pair-code', $payload);

        return [
            'token' => (string) ($data['token'] ?? ''),
            'snapshot' => is_array($data['snapshot'] ?? null) ? $data['snapshot'] : [],
        ];
    }

    /**
     * @return array{token: string, snapshot: array<string, mixed>}
     */
    public function pairWithCredentials(
        string $email,
        string $password,
        string $deviceName = 'SONIC-ZK Remote',
        ?string $remoteCode = null,
    ): array {
        $payload = [
            'email' => $email,
            'password' => $password,
            'device_name' => $deviceName,
        ];
        if ($remoteCode !== null && trim($remoteCode) !== '') {
            $payload['remote_code'] = strtoupper(trim($remoteCode));
        }

        $data = $this->post('/api/remote/pair-credentials', $payload);

        return [
            'token' => (string) ($data['token'] ?? ''),
            'snapshot' => is_array($data['snapshot'] ?? null) ? $data['snapshot'] : [],
        ];
    }

    /**
     * Register a new remote banking customer and return an active device session.
     *
     * @param  array<string, mixed>  $payload
     * @return array{token: string, snapshot: array<string, mixed>}
     */
    public function registerRemote(array $payload): array
    {
        $data = $this->post('/api/remote/register', $payload);

        return [
            'token' => (string) ($data['token'] ?? ''),
            'snapshot' => is_array($data['snapshot'] ?? null) ? $data['snapshot'] : [],
        ];
    }

    /**
     * Request a WebAuthn authentication challenge and registered credential descriptors.
     *
     * @return array{challenge: string, timeout: int, allow_credentials: list<array{type: string, id: string}>}
     */
    public function biometricsChallenge(?string $email = null, ?string $remoteCode = null): array
    {
        $payload = array_filter([
            'email' => $email !== null && trim($email) !== '' ? trim($email) : null,
            'remote_code' => $remoteCode !== null && trim($remoteCode) !== '' ? strtoupper(trim($remoteCode)) : null,
        ], static fn (?string $v): bool => $v !== null);

        $data = $this->post('/api/remote/biometrics/challenge', $payload);

        return [
            'challenge' => (string) ($data['challenge'] ?? ''),
            'timeout' => (int) ($data['timeout'] ?? 60000),
            'allow_credentials' => is_array($data['allow_credentials'] ?? null) ? $data['allow_credentials'] : [],
        ];
    }

    /**
     * Verify a WebAuthn assertion signed by the user's device fingerprint sensor.
     *
     * @param  array<string, mixed>  $payload
     * @return array{token: string, snapshot: array<string, mixed>}
     */
    public function biometricsVerify(array $payload): array
    {
        $data = $this->post('/api/remote/biometrics/verify', $payload);

        return [
            'token' => (string) ($data['token'] ?? ''),
            'snapshot' => is_array($data['snapshot'] ?? null) ? $data['snapshot'] : [],
        ];
    }

    /**
     * Enroll a new platform fingerprint credential for an already-linked remote user.
     *
     * @param  array<string, mixed>  $payload
     * @return array{enrolled: bool, snapshot: array<string, mixed>}
     */
    public function biometricsEnroll(string $token, array $payload): array
    {
        $data = $this->post('/api/remote/biometrics/enroll', $payload, $token);

        return [
            'enrolled' => (bool) ($data['enrolled'] ?? false),
            'snapshot' => is_array($data['snapshot'] ?? null) ? $data['snapshot'] : [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function snapshot(string $token): array
    {
        $data = $this->get('/api/remote/snapshot', $token);

        return is_array($data['snapshot'] ?? null) ? $data['snapshot'] : [];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function sendCommand(string $token, string $command, array $payload = []): array
    {
        $data = $this->post('/api/remote/command', array_merge($payload, [
            'command' => $command,
        ]), $token);

        return is_array($data['snapshot'] ?? null) ? $data['snapshot'] : [];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{transfer: array<string, mixed>, snapshot: array<string, mixed>}
     */
    public function initiateTransfer(string $token, array $payload): array
    {
        $data = $this->post('/api/remote/transfers/initiate', $payload, $token);

        return [
            'transfer' => is_array($data['transfer'] ?? null) ? $data['transfer'] : [],
            'snapshot' => is_array($data['snapshot'] ?? null) ? $data['snapshot'] : [],
        ];
    }

    /**
     * @return array{transfer: array<string, mixed>, snapshot: array<string, mixed>}
     */
    public function authorizeTransfer(string $token, int $transferId, string $pin): array
    {
        $data = $this->post("/api/remote/transfers/{$transferId}/authorize", [
            'pin' => $pin,
        ], $token);

        return [
            'transfer' => is_array($data['transfer'] ?? null) ? $data['transfer'] : [],
            'snapshot' => is_array($data['snapshot'] ?? null) ? $data['snapshot'] : [],
        ];
    }

    /**
     * @return array{transfer: array<string, mixed>, snapshot: array<string, mixed>}
     */
    public function cancelTransfer(string $token, int $transferId): array
    {
        $data = $this->post("/api/remote/transfers/{$transferId}/cancel", [], $token);

        return [
            'transfer' => is_array($data['transfer'] ?? null) ? $data['transfer'] : [],
            'snapshot' => is_array($data['snapshot'] ?? null) ? $data['snapshot'] : [],
        ];
    }

    /**
     * Request a single-use web-handoff URL that auto-authenticates the user in Bank SONIC-ZK.
     *
     * @return array{handoff_token: string, handoff_path: string, url: string, target: string, expires_in_seconds: int}
     */
    public function issueWebHandoff(string $token, string $target = 'dashboard'): array
    {
        $data = $this->post('/api/remote/web-handoff', [
            'target' => $target,
        ], $token);

        $path = (string) ($data['handoff_path'] ?? '');

        return [
            'handoff_token' => (string) ($data['handoff_token'] ?? ''),
            'handoff_path' => $path,
            'url' => $this->publicUrl().$path,
            'target' => (string) ($data['target'] ?? $target),
            'expires_in_seconds' => (int) ($data['expires_in_seconds'] ?? 120),
        ];
    }

    public function disconnect(string $token): void
    {
        try {
            $this->client($token)->post($this->baseUrl().'/api/remote/disconnect');
        } catch (ConnectionException) {
            // Allow clean local session unlink even if remote server is unreachable.
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function get(string $path, ?string $token = null): array
    {
        try {
            $response = $this->client($token)->get($this->baseUrl().$path);
        } catch (ConnectionException) {
            throw new BankBridgeException('Unable to reach Bank SONIC-ZK server right now.', 503);
        }

        return $this->unwrap($response);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function post(string $path, array $payload, ?string $token = null): array
    {
        try {
            $response = $this->client($token)->post($this->baseUrl().$path, $payload);
        } catch (ConnectionException) {
            throw new BankBridgeException('Unable to reach Bank SONIC-ZK server right now.', 503);
        }

        return $this->unwrap($response);
    }

    private function client(?string $token = null): PendingRequest
    {
        $request = Http::acceptJson()->timeout(8);

        if ($token !== null && $token !== '') {
            $request = $request->withToken($token);
        }

        return $request;
    }

    /**
     * @return array<string, mixed>
     */
    private function unwrap(Response $response): array
    {
        $json = $response->json();
        $payload = is_array($json) ? $json : [];

        if ($response->status() === 401) {
            throw new BankBridgeException(
                (string) ($payload['message'] ?? 'Remote session expired or revoked.'),
                401,
                unauthorized: true,
            );
        }

        if ($response->failed()) {
            $message = (string) ($payload['message'] ?? 'Bank SONIC-ZK request failed.');

            throw new BankBridgeException($message, $response->status());
        }

        return $payload;
    }
}
