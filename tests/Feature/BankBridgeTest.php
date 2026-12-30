<?php

declare(strict_types=1);

use App\Exceptions\BankBridgeException;
use App\Support\BankSonicBridge;
use App\Support\SonicZkState;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Http;

it('pairs via scanned banksonic QR payload with remote_code and syncs bank snapshot into SonicZkState', function (): void {
    Http::fake([
        '*/api/remote/pair-code' => Http::response([
            'token' => 'bearer-remote-token-123',
            'snapshot' => [
                'user' => [
                    'name' => 'Raka Pratama',
                    'customer_code' => 'SNK-88401',
                    'privacy_shield' => false,
                    'eyewear_volume' => 80,
                    'clicker_enabled' => true,
                    'clicker_volume' => 45,
                    'spatial_direction' => 'right',
                    'fingerprint_count' => 1,
                ],
                'device' => [
                    'id' => 1,
                    'device_name' => 'SONIC-ZK Remote',
                    'remote_code' => 'RMT-TEST01',
                    'last_command' => 'paired_by_qr',
                ],
                'latest_nullifier' => 'ABCD…EF12',
                'accounts' => [],
                'recipients' => [],
                'pending_transfers' => [],
            ],
        ], 200),
    ]);

    $bridge = new BankSonicBridge;
    $paired = $bridge->pairWithCode('banksonic-pair:SNK49A', 'SONIC-ZK Remote', 'RMT-TEST01');

    Http::assertSent(static function ($request): bool {
        return str_ends_with($request->url(), '/api/remote/pair-code')
            && $request['pairing_code'] === 'banksonic-pair:SNK49A'
            && $request['remote_code'] === 'RMT-TEST01';
    });

    $session = new Store('test', new ArraySessionHandler(10));
    $stateManager = new SonicZkState($session);
    $stateManager->setBankConnection($paired['token'], $paired['snapshot']);

    $state = $stateManager->all();
    expect($state['bank_linked'])->toBeTrue()
        ->and($state['remote_code'])->toBe('RMT-TEST01')
        ->and($state['eyewear_volume'])->toBe(80)
        ->and($state['clicker_volume'])->toBe(45)
        ->and($state['spatial_direction'])->toBe('right')
        ->and($state['nullifier'])->toBe('ABCD…EF12');

    $stateManager->clearBankConnection();
    expect($stateManager->all()['bank_linked'])->toBeFalse()
        ->and($stateManager->all()['remote_code'])->toBe('RMT-TEST01');
});

it('registers remote customer and bridges WebAuthn biometric challenge, verify, and enroll', function (): void {
    Http::fake([
        '*/api/remote/register' => Http::response([
            'token' => 'reg-token-1',
            'snapshot' => [
                'user' => ['name' => 'Budi Santoso', 'customer_code' => 'SNK-99001'],
                'device' => ['remote_code' => 'RMT-NEW001'],
            ],
        ], 201),
        '*/api/remote/biometrics/challenge' => Http::response([
            'challenge' => 'challenge-abc',
            'timeout' => 60000,
            'allow_credentials' => [['type' => 'public-key', 'id' => 'cred-1']],
        ], 200),
        '*/api/remote/biometrics/verify' => Http::response([
            'token' => 'bio-token-2',
            'snapshot' => [
                'user' => ['name' => 'Budi Santoso', 'customer_code' => 'SNK-99001', 'fingerprint_count' => 1],
                'device' => ['remote_code' => 'RMT-NEW001'],
            ],
        ], 200),
        '*/api/remote/biometrics/enroll' => Http::response([
            'enrolled' => true,
            'snapshot' => [
                'user' => ['name' => 'Budi Santoso', 'customer_code' => 'SNK-99001', 'fingerprint_count' => 2],
            ],
        ], 200),
        '*/api/remote/web-handoff' => Http::response([
            'handoff_token' => 'sso-tok-999',
            'handoff_path' => '/remote/handoff/sso-tok-999',
            'target' => 'dashboard',
            'expires_in_seconds' => 120,
        ], 200),
    ]);

    $bridge = new BankSonicBridge;

    $registered = $bridge->registerRemote([
        'name' => 'Budi Santoso',
        'pin' => '123456',
        'remote_code' => 'RMT-NEW001',
    ]);
    expect($registered['token'])->toBe('reg-token-1');

    $challenge = $bridge->biometricsChallenge(remoteCode: 'RMT-NEW001');
    expect($challenge['challenge'])->toBe('challenge-abc')
        ->and($challenge['allow_credentials'][0]['id'])->toBe('cred-1');

    $verified = $bridge->biometricsVerify([
        'challenge' => 'challenge-abc',
        'credential_id' => 'cred-1',
        'client_data_json' => 'e30',
        'authenticator_data' => 'AQ',
        'signature' => 'AQ',
    ]);
    expect($verified['token'])->toBe('bio-token-2');

    $enrolled = $bridge->biometricsEnroll('bio-token-2', [
        'credential_id' => 'cred-2',
        'public_key' => 'cHVi',
        'device_label' => 'Pixel Sensor',
    ]);
    expect($enrolled['enrolled'])->toBeTrue();

    $handoff = $bridge->issueWebHandoff('bio-token-2', 'dashboard');
    expect($handoff['handoff_path'])->toBe('/remote/handoff/sso-tok-999')
        ->and($handoff['url'])->toEndWith('/remote/handoff/sso-tok-999');
});

it('throws unauthorized BankBridgeException when bank token is rejected', function (): void {
    Http::fake([
        '*/api/remote/snapshot' => Http::response(['message' => 'Unauthenticated remote device token.'], 401),
    ]);

    $bridge = new BankSonicBridge;

    expect(fn () => $bridge->snapshot('revoked-token'))
        ->toThrow(BankBridgeException::class, 'Unauthenticated remote device token.');
});
