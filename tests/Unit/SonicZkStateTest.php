<?php

declare(strict_types=1);

use App\Support\SonicZkState;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;

it('returns default accessibility and transaction state', function (): void {
    $session = new Store('test', new ArraySessionHandler(10));
    $state = (new SonicZkState($session))->all();

    expect($state['auth_method'])->toBe('fingerprint')
        ->and($state['spatial_direction'])->toBe('center')
        ->and($state['ble_fallback'])->toBeTrue()
        ->and($state['eyewear_volume'])->toBe(65)
        ->and($state['clicker_enabled'])->toBeTrue()
        ->and($state['clicker_volume'])->toBe(50)
        ->and($state['selected_zone'])->toBe('right')
        ->and($state['nullifier'])->toBe('7B4C…92E1')
        ->and($state['selected_option']['amount'])->toBe('Rp 500.000');
});

it('updates preferences, clamps volumes, selects zones, and generates unique nullifiers', function (): void {
    $session = new Store('test', new ArraySessionHandler(10));
    $manager = new SonicZkState($session);

    $manager->updatePreferences('gesture', 'left', false, 140, false, -15);
    $manager->selectZone('center');
    $nullifier = $manager->completeAuthorization();

    $state = $manager->all();

    expect($state['auth_method'])->toBe('gesture')
        ->and($state['spatial_direction'])->toBe('left')
        ->and($state['ble_fallback'])->toBeFalse()
        ->and($state['eyewear_volume'])->toBe(100)
        ->and($state['clicker_enabled'])->toBeFalse()
        ->and($state['clicker_volume'])->toBe(0)
        ->and($state['selected_zone'])->toBe('center')
        ->and($state['selected_option']['amount'])->toBe('Rp 300.000')
        ->and($nullifier)->toMatch('/^[0-9A-F]{4}…[0-9A-F]{4}$/');
});
