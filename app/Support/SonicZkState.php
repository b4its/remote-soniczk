<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Session\Session;

/**
 * Manages SONIC-ZK accessibility preferences, active transaction state, and Bank SONIC-ZK pairing in session.
 */
final class SonicZkState
{
    private const string SESSION_KEY = 'soniczk';

    public const string TERMINAL_CODE = 'ATM-SMD-04';

    public function __construct(
        private readonly Session $session,
    ) {}

    /**
     * Retrieve the full session state merged with safe defaults.
     *
     * @return array{
     *     auth_method: string,
     *     spatial_direction: string,
     *     ble_fallback: bool,
     *     eyewear_volume: int,
     *     clicker_enabled: bool,
     *     clicker_volume: int,
     *     selected_zone: string,
     *     nullifier: string,
     *     terminal_code: string,
     *     selected_option: array{zone: string, directionLabel: string, amount: string, rawAmount: int},
     *     bank_token: string|null,
     *     bank_linked: bool,
     *     bank_snapshot: array<string, mixed>|null,
     *     bank_transfer_id: int|null,
     *     last_bank_receipt: array<string, mixed>|null,
     *     selected_recipient_index: int,
     *     remote_mode: string,
     *     remote_code: string
     * }
     */
    public function all(): array
    {
        /** @var array<string, mixed> $stored */
        $stored = $this->session->get(self::SESSION_KEY, []);

        $selectedZone = is_string($stored['selected_zone'] ?? null) ? $stored['selected_zone'] : 'right';
        $authMethod = is_string($stored['auth_method'] ?? null) ? $stored['auth_method'] : 'fingerprint';
        $spatialDirection = is_string($stored['spatial_direction'] ?? null) ? $stored['spatial_direction'] : 'center';
        $bleFallback = is_bool($stored['ble_fallback'] ?? null) ? $stored['ble_fallback'] : true;
        $eyewearVolume = $this->clampVolume(is_int($stored['eyewear_volume'] ?? null) ? $stored['eyewear_volume'] : 65);
        $clickerEnabled = is_bool($stored['clicker_enabled'] ?? null) ? $stored['clicker_enabled'] : true;
        $clickerVolume = $this->clampVolume(is_int($stored['clicker_volume'] ?? null) ? $stored['clicker_volume'] : 50);
        $nullifier = is_string($stored['nullifier'] ?? null) ? $stored['nullifier'] : '7B4C…92E1';

        $bankToken = is_string($stored['bank_token'] ?? null) && $stored['bank_token'] !== '' ? $stored['bank_token'] : null;
        $bankSnapshot = is_array($stored['bank_snapshot'] ?? null) ? $stored['bank_snapshot'] : null;
        $bankTransferId = is_int($stored['bank_transfer_id'] ?? null) ? $stored['bank_transfer_id'] : null;
        $lastBankReceipt = is_array($stored['last_bank_receipt'] ?? null) ? $stored['last_bank_receipt'] : null;
        $selectedRecipientIndex = is_int($stored['selected_recipient_index'] ?? null) ? max(0, $stored['selected_recipient_index']) : 0;
        $remoteMode = is_string($stored['remote_mode'] ?? null) && in_array($stored['remote_mode'], ['transfer', 'authorize'], true)
            ? $stored['remote_mode']
            : 'transfer';

        $remoteCode = is_string($stored['remote_code'] ?? null) && trim($stored['remote_code']) !== ''
            ? strtoupper(trim($stored['remote_code']))
            : null;
        if ($remoteCode === null) {
            $remoteCode = 'RMT-'.strtoupper(bin2hex(random_bytes(3)));
            $stored['remote_code'] = $remoteCode;
            $this->session->put(self::SESSION_KEY, $stored);
        }

        return [
            'auth_method' => $authMethod,
            'spatial_direction' => $spatialDirection,
            'ble_fallback' => $bleFallback,
            'eyewear_volume' => $eyewearVolume,
            'clicker_enabled' => $clickerEnabled,
            'clicker_volume' => $clickerVolume,
            'selected_zone' => $selectedZone,
            'nullifier' => $nullifier,
            'terminal_code' => self::TERMINAL_CODE,
            'selected_option' => $this->zoneOption($selectedZone),
            'bank_token' => $bankToken,
            'bank_linked' => $bankToken !== null && $bankSnapshot !== null,
            'bank_snapshot' => $bankSnapshot,
            'bank_transfer_id' => $bankTransferId,
            'last_bank_receipt' => $lastBankReceipt,
            'selected_recipient_index' => $selectedRecipientIndex,
            'remote_mode' => $remoteMode,
            'remote_code' => $remoteCode,
        ];
    }

    public function updatePreferences(
        string $authMethod,
        string $spatialDirection,
        bool $bleFallback,
        int $eyewearVolume,
        bool $clickerEnabled,
        int $clickerVolume,
    ): void {
        $state = $this->all();
        $state['auth_method'] = $authMethod;
        $state['spatial_direction'] = $spatialDirection;
        $state['ble_fallback'] = $bleFallback;
        $state['eyewear_volume'] = $this->clampVolume($eyewearVolume);
        $state['clicker_enabled'] = $clickerEnabled;
        $state['clicker_volume'] = $this->clampVolume($clickerVolume);

        $this->put($state);
    }

    public function selectZone(string $zone): void
    {
        $state = $this->all();
        $state['selected_zone'] = $this->zoneOption($zone)['zone'];

        $this->put($state);
    }

    public function completeAuthorization(): string
    {
        $state = $this->all();
        $prefix = strtoupper(bin2hex(random_bytes(2)));
        $suffix = strtoupper(bin2hex(random_bytes(2)));
        $nullifier = "{$prefix}…{$suffix}";
        $state['nullifier'] = $nullifier;

        $this->put($state);

        return $nullifier;
    }

    public function resetSession(): void
    {
        $state = $this->all();
        $state['selected_zone'] = 'right';
        $state['bank_transfer_id'] = null;

        $this->put($state);
    }

    /**
     * @param  array<string, mixed>  $snapshot
     */
    public function setBankConnection(string $token, array $snapshot): void
    {
        $state = $this->all();
        $state['bank_token'] = $token;
        $state = $this->mergeBankSnapshot($state, $snapshot);

        $this->put($state);
    }

    /**
     * @param  array<string, mixed>  $snapshot
     */
    public function updateBankSnapshot(array $snapshot): void
    {
        $state = $this->all();
        $state = $this->mergeBankSnapshot($state, $snapshot);

        $this->put($state);
    }

    public function clearBankConnection(): void
    {
        $state = $this->all();
        $state['bank_token'] = null;
        $state['bank_snapshot'] = null;
        $state['bank_transfer_id'] = null;
        $state['last_bank_receipt'] = null;
        $state['selected_recipient_index'] = 0;

        $this->put($state);
    }

    /**
     * @param  array<string, mixed>|null  $receipt
     */
    public function setActiveBankTransfer(?int $transferId, ?array $receipt = null): void
    {
        $state = $this->all();
        $state['bank_transfer_id'] = $transferId;
        if ($receipt !== null) {
            $state['last_bank_receipt'] = $receipt;
            if (is_string($receipt['nullifier'] ?? null) && $receipt['nullifier'] !== '') {
                $state['nullifier'] = $receipt['nullifier'];
            }
        }

        $this->put($state);
    }

    public function setRemoteMode(string $mode): void
    {
        $state = $this->all();
        $state['remote_mode'] = in_array($mode, ['transfer', 'authorize'], true) ? $mode : 'transfer';

        $this->put($state);
    }

    public function setRemoteCode(string $remoteCode): void
    {
        $normalized = strtoupper(trim($remoteCode));
        if ($normalized === '') {
            return;
        }

        $state = $this->all();
        $state['remote_code'] = $normalized;

        $this->put($state);
    }

    public function setSelectedRecipientIndex(int $index): void
    {
        $state = $this->all();
        $state['selected_recipient_index'] = max(0, $index);

        $this->put($state);
    }

    /**
     * Resolve display details for a 3-way spatial menu zone.
     *
     * @return array{zone: string, directionLabel: string, amount: string, rawAmount: int}
     */
    public function zoneOption(string $zone): array
    {
        return match ($zone) {
            'left' => [
                'zone' => 'left',
                'directionLabel' => 'Left',
                'amount' => 'Rp 100.000',
                'rawAmount' => 100_000,
            ],
            'center' => [
                'zone' => 'center',
                'directionLabel' => 'Center',
                'amount' => 'Rp 300.000',
                'rawAmount' => 300_000,
            ],
            default => [
                'zone' => 'right',
                'directionLabel' => 'Right',
                'amount' => 'Rp 500.000',
                'rawAmount' => 500_000,
            ],
        };
    }

    private function clampVolume(int $volume): int
    {
        return max(0, min(100, $volume));
    }

    /**
     * @param  array<string, mixed>  $state
     * @param  array<string, mixed>  $snapshot
     * @return array<string, mixed>
     */
    private function mergeBankSnapshot(array $state, array $snapshot): array
    {
        $state['bank_snapshot'] = $snapshot;

        $user = is_array($snapshot['user'] ?? null) ? $snapshot['user'] : [];
        if (is_int($user['eyewear_volume'] ?? null)) {
            $state['eyewear_volume'] = $this->clampVolume($user['eyewear_volume']);
        }
        if (is_bool($user['clicker_enabled'] ?? null)) {
            $state['clicker_enabled'] = $user['clicker_enabled'];
        }
        if (is_int($user['clicker_volume'] ?? null)) {
            $state['clicker_volume'] = $this->clampVolume($user['clicker_volume']);
        }
        if (is_string($user['spatial_direction'] ?? null) && in_array($user['spatial_direction'], ['left', 'center', 'right'], true)) {
            $state['spatial_direction'] = $user['spatial_direction'];
        }
        if (is_string($snapshot['latest_nullifier'] ?? null) && $snapshot['latest_nullifier'] !== '') {
            $state['nullifier'] = $snapshot['latest_nullifier'];
        }
        if (is_string($snapshot['device']['remote_code'] ?? null) && $snapshot['device']['remote_code'] !== '') {
            $state['remote_code'] = strtoupper(trim((string) $snapshot['device']['remote_code']));
        }

        return $state;
    }

    /**
     * @param  array<string, mixed>  $state
     */
    private function put(array $state): void
    {
        unset($state['selected_option'], $state['terminal_code'], $state['bank_linked']);
        $this->session->put(self::SESSION_KEY, $state);
    }
}
