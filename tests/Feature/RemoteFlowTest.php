<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;

function mockBankSnapshot(bool $shielded = false, array $pendingTransfers = []): array
{
    return [
        'user' => [
            'name' => 'Raka Pratama',
            'email' => 'raka@banksonic.test',
            'customer_code' => 'SNK-88401',
            'privacy_shield' => $shielded,
            'eyewear_volume' => 65,
            'clicker_enabled' => true,
            'clicker_volume' => 50,
            'spatial_direction' => 'center',
            'auth_method' => 'pin',
            'total_balance' => 24_750_000,
            'formatted_total_balance' => $shielded ? 'Rp ••••••••' : 'Rp 24.750.000',
        ],
        'device' => [
            'id' => 1,
            'device_name' => 'SONIC-ZK Remote',
            'last_command' => 'paired',
        ],
        'accounts' => [
            [
                'id' => 1,
                'account_name' => 'Primary Checking',
                'account_number' => '884010293841',
                'formatted_number' => '8840 1029 3841',
                'balance' => 24_750_000,
                'formatted_balance' => $shielded ? 'Rp ••••••••' : 'Rp 24.750.000',
                'is_primary' => true,
                'status' => 'active',
            ],
        ],
        'recipients' => [
            [
                'id' => 10,
                'bank_code' => 'SONIC',
                'bank_name' => 'Bank SONIC-ZK',
                'account_number' => '884020487712',
                'formatted_number' => '8840 2048 7712',
                'account_holder_name' => 'Siti Nurhaliza',
                'alias' => 'Siti Studio',
                'is_favorite' => true,
            ],
            [
                'id' => 11,
                'bank_code' => 'BCA',
                'bank_name' => 'Bank Central Asia (BCA)',
                'account_number' => '5210489210',
                'formatted_number' => '5210489210',
                'account_holder_name' => 'Budi Santoso',
                'alias' => 'Budi Vendor',
                'is_favorite' => true,
            ],
        ],
        'pending_transfers' => $pendingTransfers,
        'recent_transfers' => [],
        'latest_nullifier' => '7B4C…92E1',
    ];
}

it('pairs via code, displays the Kiri Tengah Kanan remote deck, cycles recipients, and toggles privacy shield', function (): void {
    Http::fake([
        '*/api/remote/pair-code' => Http::response([
            'token' => 'remote-token-xyz',
            'snapshot' => mockBankSnapshot(),
        ], 200),
        '*/api/remote/snapshot' => Http::response([
            'snapshot' => mockBankSnapshot(),
        ], 200),
        '*/api/remote/command' => Http::response([
            'snapshot' => mockBankSnapshot(shielded: true),
        ], 200),
        '*/api/remote/qr-pass' => Http::response([
            'qr_token' => 'qr-abc',
            'qr_payload' => 'soniczk-qr:qr-abc',
            'expires_in_seconds' => 300,
        ], 200),
    ]);

    $token = 'soniczk-remote-flow-token';

    $this->withSession(['_token' => $token])
        ->post(route('remote.pair.code'), [
            '_token' => $token,
            'pairing_code' => '7A4K9P',
        ])
        ->assertRedirect(route('app.ready'));

    $this->get(route('app.ready'))
        ->assertOk()
        ->assertSee('KIRI')
        ->assertSee('TENGAH')
        ->assertSee('KANAN')
        ->assertSee('Siti Nurhaliza')
        ->assertSee('Rp 24.750.000');

    $this->withSession(['_token' => $token])
        ->postJson(route('remote.command'), [
            '_token' => $token,
            'action' => 'next_recipient',
        ])
        ->assertOk()
        ->assertJsonPath('state.selected_recipient_index', 1);

    $this->withSession(['_token' => $token])
        ->postJson(route('remote.command'), [
            '_token' => $token,
            'action' => 'toggle_privacy_shield',
        ])
        ->assertOk()
        ->assertJsonPath('state.bank_snapshot.user.privacy_shield', true);

    $this->withSession(['_token' => $token])
        ->postJson(route('remote.qr-pass'), [
            '_token' => $token,
        ])
        ->assertOk()
        ->assertJson(['qr_payload' => 'soniczk-qr:qr-abc']);
});

it('initiates and authorizes a real bank transfer through the remote flow and renders bank receipt', function (): void {
    $pending = [
        'id' => 77,
        'reference_code' => 'TRF-20261230-REM077',
        'nullifier' => null,
        'status' => 'pending_authorization',
        'recipient_bank_code' => 'SONIC',
        'recipient_name' => 'Siti Nurhaliza',
        'formatted_amount' => 'Rp 300.000',
    ];

    $completed = array_merge($pending, [
        'nullifier' => 'AA11…BB22',
        'status' => 'completed',
    ]);

    Http::fake([
        '*/api/remote/pair-credentials' => Http::response([
            'token' => 'remote-token-auth',
            'snapshot' => mockBankSnapshot(),
        ], 200),
        '*/api/remote/transfers/initiate' => Http::response([
            'transfer' => $pending,
            'snapshot' => mockBankSnapshot(false, [$pending]),
        ], 201),
        '*/api/remote/snapshot' => Http::response([
            'snapshot' => mockBankSnapshot(false, [$pending]),
        ], 200),
        '*/api/remote/transfers/77/authorize' => Http::response([
            'transfer' => $completed,
            'snapshot' => mockBankSnapshot(false, []),
        ], 200),
    ]);

    $token = 'soniczk-remote-transfer-token';

    $this->withSession(['_token' => $token])
        ->post(route('remote.pair.credentials'), [
            '_token' => $token,
            'email' => 'raka@banksonic.test',
            'password' => 'password',
        ])
        ->assertRedirect(route('app.ready'));

    $this->withSession(['_token' => $token])
        ->post(route('remote.transfers.initiate'), [
            '_token' => $token,
            'zone' => 'center',
            'recipient_id' => 10,
        ])
        ->assertRedirect(route('app.authorization'));

    $this->get(route('app.authorization'))
        ->assertOk()
        ->assertSee('TRF-20261230-REM077')
        ->assertSee('Siti Nurhaliza');

    $this->withSession(['_token' => $token])
        ->post(route('app.authorization.verify'), [
            '_token' => $token,
            'pin' => '123456',
        ])
        ->assertRedirect(route('app.receipt'));

    $this->get(route('app.receipt'))
        ->assertOk()
        ->assertSee('Bank Transfer Authorized')
        ->assertSee('TRF-20261230-REM077')
        ->assertSee('AA11…BB22');
});
