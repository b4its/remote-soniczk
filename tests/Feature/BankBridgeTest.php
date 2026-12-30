<?php

declare(strict_types=1);

use App\Exceptions\BankBridgeException;
use App\Support\BankSonicBridge;
use App\Support\SonicZkState;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Http;

it('pairs via code, issues QR passes, and syncs bank snapshot into SonicZkState', function (): void {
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
                ],
                'latest_nullifier' => 'ABCD…EF12',
                'accounts' => [],
                'recipients' => [],
                'pending_transfers' => [],
            ],
        ], 200),
        '*/api/remote/qr-pass' => Http::response([
            'qr_token' => 'enc-token',
            'qr_payload' => 'soniczk-qr:enc-token',
            'expires_in_seconds' => 300,
        ], 200),
    ]);

    $bridge = new BankSonicBridge;
    $paired = $bridge->pairWithCode('snk49a');

    $session = new Store('test', new ArraySessionHandler(10));
    $stateManager = new SonicZkState($session);
    $stateManager->setBankConnection($paired['token'], $paired['snapshot']);

    $state = $stateManager->all();
    expect($state['bank_linked'])->toBeTrue()
        ->and($state['eyewear_volume'])->toBe(80)
        ->and($state['clicker_volume'])->toBe(45)
        ->and($state['spatial_direction'])->toBe('right')
        ->and($state['nullifier'])->toBe('ABCD…EF12');

    $qr = $bridge->issueQrPass($paired['token']);
    expect($qr['qr_payload'])->toBe('soniczk-qr:enc-token');
});

it('throws unauthorized BankBridgeException when bank token is rejected', function (): void {
    Http::fake([
        '*/api/remote/snapshot' => Http::response(['message' => 'Unauthenticated remote device token.'], 401),
    ]);

    $bridge = new BankSonicBridge;

    expect(fn () => $bridge->snapshot('revoked-token'))
        ->toThrow(BankBridgeException::class, 'Unauthenticated remote device token.');
});
