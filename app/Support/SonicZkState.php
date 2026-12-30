<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Session\Session;

/**
 * Manages SONIC-ZK accessibility preferences and active transaction state in session.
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
     *     selected_option: array{zone: string, directionLabel: string, amount: string}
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

        $this->put($state);
    }

    /**
     * Resolve display details for a 3-way spatial menu zone.
     *
     * @return array{zone: string, directionLabel: string, amount: string}
     */
    public function zoneOption(string $zone): array
    {
        return match ($zone) {
            'left' => [
                'zone' => 'left',
                'directionLabel' => 'Left',
                'amount' => 'Rp 100.000',
            ],
            'center' => [
                'zone' => 'center',
                'directionLabel' => 'Center',
                'amount' => 'Rp 300.000',
            ],
            default => [
                'zone' => 'right',
                'directionLabel' => 'Right',
                'amount' => 'Rp 500.000',
            ],
        };
    }

    private function clampVolume(int $volume): int
    {
        return max(0, min(100, $volume));
    }

    /**
     * @param  array<string, mixed>  $state
     */
    private function put(array $state): void
    {
        unset($state['selected_option'], $state['terminal_code']);
        $this->session->put(self::SESSION_KEY, $state);
    }
}
