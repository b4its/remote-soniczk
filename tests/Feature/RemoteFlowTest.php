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
            'fingerprint_count' => 1,
            'total_balance' => 24_750_000,
            'formatted_total_balance' => $shielded ? 'Rp ••••••••' : 'Rp 24.750.000',
        ],
        'device' => [
            'id' => 1,
            'device_name' => 'SONIC-ZK Remote',
            'remote_code' => 'RMT-XYZ999',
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

it('shows camera QR scanner, unique remote code, quick test accounts, and registration with optional fingerprint when unlinked', function (): void {
    $this->get(route('app.ready'))
        ->assertOk()
        ->assertSee('Open Camera to Scan QR')
        ->assertSee('RMT-')
        ->assertSee('FIRST-TIME REMOTE REGISTRATION')
        ->assertSee('6-DIGIT PIN')
        ->assertSee('FINGERPRINT BIOMETRICS (OPTIONAL)')
        ->assertSee('QUICK TEST ACCOUNTS (PIN: 123456)')
        ->assertSee('Raka Pratama')
        ->assertSee('Siti Nurhaliza')
        ->assertSee('Andi Wijaya');
});

it('pairs via scanned banksonic QR payload, displays Kiri Tengah Kanan remote deck, cycles recipients, and toggles privacy shield', function (): void {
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
    ]);

    $token = 'soniczk-remote-flow-token';

    $this->withSession(['_token' => $token])
        ->postJson(route('remote.pair.code'), [
            '_token' => $token,
            'pairing_code' => 'banksonic-pair:7A4K9P',
            'remote_code' => 'RMT-XYZ999',
        ])
        ->assertOk()
        ->assertJson(['ok' => true])
        ->assertJsonPath('state.remote_code', 'RMT-XYZ999');

    Http::assertSent(static function ($request): bool {
        return str_ends_with($request->url(), '/api/remote/pair-code')
            && $request['pairing_code'] === 'banksonic-pair:7A4K9P'
            && $request['remote_code'] === 'RMT-XYZ999';
    });

    $this->get(route('app.ready'))
        ->assertOk()
        ->assertSee('KIRI')
        ->assertSee('TENGAH')
        ->assertSee('KANAN')
        ->assertSee('Siti Nurhaliza')
        ->assertSee('Rp 24.750.000')
        ->assertSee('RMT-XYZ999')
        ->assertDontSee('03 QR Login');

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
});

it('synchronizes ATM menu, withdrawal confirmation, and reset commands between soniczk deck and banksonic API', function (): void {
    $amountSnapshot = mockBankSnapshot();
    $amountSnapshot['atm'] = [
        'screen' => 'withdraw_amount',
        'title' => 'TARIK TUNAI · MASUKKAN NOMINAL',
        'prompt' => 'Pilih nominal penarikan tunai yang Anda inginkan:',
        'status_tag' => 'STEP 01 / NOMINAL',
        'buttons' => [
            'left' => ['label' => 'Kembali', 'hint' => '<-----------'],
            'center' => ['label' => 'Rp 100.000', 'hint' => '• 100 RIBU •'],
            'right' => ['label' => 'Rp 200.000', 'hint' => '----------->'],
        ],
    ];

    $confirmSnapshot = mockBankSnapshot();
    $confirmSnapshot['atm'] = [
        'screen' => 'withdraw_confirm',
        'title' => 'VERIFIKASI TARIK TUNAI',
        'prompt' => 'Apakah Anda ingin menarik tunai sebesar Rp 100.000?',
        'status_tag' => 'STEP 02 / VERIFIKASI',
        'buttons' => [
            'left' => ['label' => 'Tidak (Menu Utama)', 'hint' => '<-----------'],
            'center' => ['label' => 'Tidak (Ubah Nominal)', 'hint' => '• BATAL •'],
            'right' => ['label' => 'Iya, Tarik Tunai', 'hint' => '----------->'],
        ],
    ];

    Http::fake([
        '*/api/remote/quick-login' => Http::response([], 404),
        '*/api/remote/pair-credentials' => Http::response([
            'token' => 'atm-remote-tok',
            'snapshot' => $amountSnapshot,
        ], 200),
        '*/api/remote/command' => Http::sequence()
            ->push(['snapshot' => $confirmSnapshot], 200)
            ->push(['snapshot' => mockBankSnapshot()], 200),
        '*/api/remote/snapshot' => Http::response(['snapshot' => $amountSnapshot], 200),
    ]);

    $token = 'soniczk-atm-sync-token';

    $this->withSession(['_token' => $token])
        ->post(route('remote.quick-login'), [
            '_token' => $token,
            'account' => 'raka',
        ])
        ->assertRedirect(route('app.ready'));

    $this->get(route('app.ready'))
        ->assertOk()
        ->assertSee('TARIK TUNAI · MASUKKAN NOMINAL')
        ->assertSee('Rp 100.000')
        ->assertSee('Rp 200.000');

    $this->withSession(['_token' => $token])
        ->postJson(route('remote.command'), [
            '_token' => $token,
            'action' => 'center',
        ])
        ->assertOk()
        ->assertJsonPath('state.bank_snapshot.atm.screen', 'withdraw_confirm')
        ->assertJsonPath('state.bank_snapshot.atm.prompt', 'Apakah Anda ingin menarik tunai sebesar Rp 100.000?');

    $this->withSession(['_token' => $token])
        ->postJson(route('remote.command'), [
            '_token' => $token,
            'action' => 'reset_atm',
        ])
        ->assertOk();
});

it('registers a first-time user with Name, 6-digit PIN, and optional fingerprint credential into an active session', function (): void {
    Http::fake([
        '*/api/remote/register' => Http::response([
            'token' => 'registered-remote-token',
            'snapshot' => mockBankSnapshot(),
        ], 201),
    ]);

    $token = 'soniczk-register-token';

    $this->withSession(['_token' => $token])
        ->post(route('remote.register'), [
            '_token' => $token,
            'name' => 'Budi Santoso',
            'pin' => '654321',
            'remote_code' => 'RMT-FIRST1',
            'fingerprint_credential_id' => 'cred-fp-123',
            'fingerprint_public_key' => 'cHViLWtleQ==',
            'fingerprint_device_label' => 'Laptop Sensor',
        ])
        ->assertRedirect(route('app.ready'));

    Http::assertSent(static function ($request): bool {
        return str_ends_with($request->url(), '/api/remote/register')
            && $request['name'] === 'Budi Santoso'
            && $request['pin'] === '654321'
            && $request['remote_code'] === 'RMT-FIRST1'
            && $request['fingerprint_credential_id'] === 'cred-fp-123';
    });
});

it('authenticates via registered fingerprint biometrics and enrolls additional device fingerprint', function (): void {
    Http::fake([
        '*/api/remote/biometrics/challenge' => Http::response([
            'challenge' => 'bio-challenge-001',
            'timeout' => 60000,
            'allow_credentials' => [
                ['type' => 'public-key', 'id' => 'cred-existing-1'],
            ],
        ], 200),
        '*/api/remote/biometrics/verify' => Http::response([
            'token' => 'biometric-session-token',
            'snapshot' => mockBankSnapshot(),
        ], 200),
        '*/api/remote/biometrics/enroll' => Http::response([
            'enrolled' => true,
            'snapshot' => mockBankSnapshot(),
        ], 200),
    ]);

    $token = 'soniczk-biometric-token';

    $this->withSession(['_token' => $token])
        ->postJson(route('remote.biometrics.challenge'), [
            '_token' => $token,
            'remote_code' => 'RMT-XYZ999',
        ])
        ->assertOk()
        ->assertJson([
            'challenge' => 'bio-challenge-001',
        ]);

    $this->withSession(['_token' => $token])
        ->postJson(route('remote.biometrics.verify'), [
            '_token' => $token,
            'challenge' => 'bio-challenge-001',
            'credential_id' => 'cred-existing-1',
            'client_data_json' => 'e30',
            'authenticator_data' => 'AQ',
            'signature' => 'AQ',
            'remote_code' => 'RMT-XYZ999',
        ])
        ->assertOk()
        ->assertJson(['ok' => true])
        ->assertJsonPath('state.bank_linked', true);

    $this->withSession(['_token' => $token])
        ->postJson(route('remote.biometrics.enroll'), [
            '_token' => $token,
            'credential_id' => 'cred-extra-2',
            'public_key' => 'cHViLWV4dHJh',
            'device_label' => 'Phone Sensor',
        ])
        ->assertOk()
        ->assertJson([
            'ok' => true,
            'enrolled' => true,
        ]);
});

it('quick logs into pre-seeded test accounts and switches active remote account cleanly', function (): void {
    $andiSnapshot = mockBankSnapshot();
    $andiSnapshot['user']['name'] = 'Andi Wijaya';
    $andiSnapshot['user']['customer_code'] = 'SNK-88403';

    $sitiSnapshot = mockBankSnapshot();
    $sitiSnapshot['user']['name'] = 'Siti Nurhaliza';
    $sitiSnapshot['user']['customer_code'] = 'SNK-88402';

    Http::fake([
        '*/api/remote/pair-credentials' => Http::sequence()
            ->push(['token' => 'quick-andi-token', 'snapshot' => $andiSnapshot], 200)
            ->push(['token' => 'quick-siti-token', 'snapshot' => $sitiSnapshot], 200),
        '*/api/remote/disconnect' => Http::response(['disconnected' => true], 200),
        '*/api/remote/snapshot' => Http::sequence()
            ->push(['snapshot' => $andiSnapshot], 200)
            ->push(['snapshot' => $sitiSnapshot], 200),
        '*/api/remote/web-handoff' => Http::response([
            'handoff_token' => 'live-sso-abc',
            'handoff_path' => '/remote/handoff/live-sso-abc',
            'target' => 'dashboard',
            'expires_in_seconds' => 120,
        ], 200),
    ]);

    $token = 'soniczk-quick-token';

    $this->withSession(['_token' => $token])
        ->post(route('remote.quick-login'), [
            '_token' => $token,
            'account' => 'andi',
            'remote_code' => 'RMT-QUICK1',
        ])
        ->assertRedirect(route('app.ready'));

    $this->get(route('app.ready'))
        ->assertOk()
        ->assertSee('Andi Wijaya')
        ->assertSee('SNK-88403')
        ->assertSee('QUICK SWITCH (TEST · PIN 123456)')
        ->assertSee('LIVE BANK SONIC-ZK PREVIEW')
        ->assertSee('AUTO-CONNECTED')
        ->assertSee('Open Bank');

    $this->getJson(route('remote.open-bank', ['target' => 'dashboard']))
        ->assertOk()
        ->assertJson([
            'ok' => true,
            'target' => 'dashboard',
        ]);

    $this->withSession(['_token' => $token])
        ->post(route('remote.quick-login'), [
            '_token' => $token,
            'account' => 'siti',
            'remote_code' => 'RMT-QUICK1',
        ])
        ->assertRedirect(route('app.ready'));

    $this->get(route('app.ready'))
        ->assertOk()
        ->assertSee('Siti Nurhaliza')
        ->assertSee('SNK-88402');

    Http::assertSent(static function ($request): bool {
        return str_ends_with($request->url(), '/api/remote/disconnect');
    });
});

it('auto-connects when launched with ?pair=CODE from Bank SONIC-ZK and redirects cleanly back to Bank', function (): void {
    Http::fake([
        '*/api/remote/pair-code' => Http::response([
            'token' => 'launched-pair-tok',
            'snapshot' => mockBankSnapshot(),
        ], 200),
        '*/api/remote/snapshot' => Http::response([
            'snapshot' => mockBankSnapshot(),
        ], 200),
        '*/api/remote/web-handoff' => Http::response([
            'handoff_token' => 'sso-back-1',
            'handoff_path' => '/remote/handoff/sso-back-1',
            'target' => 'dashboard',
            'expires_in_seconds' => 120,
        ], 200),
    ]);

    $this->get(route('app.ready', ['pair' => 'BANK99']))
        ->assertRedirect(route('app.ready'));

    $this->get(route('app.ready'))
        ->assertOk()
        ->assertSee('Raka Pratama')
        ->assertSee(route('remote.open-bank'), false);

    $expectedBankUrl = rtrim((string) config('services.banksonic.public_url'), '/').'/remote/handoff/sso-back-1';

    $this->get(route('remote.open-bank'))
        ->assertRedirect($expectedBankUrl);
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
