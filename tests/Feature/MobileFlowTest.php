<?php

declare(strict_types=1);

it('renders the five SONIC-ZK mobile screens across their dedicated routes', function (): void {
    $this->get(route('app.ready'))
        ->assertSuccessful()
        ->assertViewIs('mobile.ready')
        ->assertSee('Ready to tap.')
        ->assertSee('Bone-Conduction Eyewear')
        ->assertSee('Pocket Clicker')
        ->assertSee('Vol 65%')
        ->assertSee('Test 3D Spatial Audio');

    $this->get(route('app.preferences'))
        ->assertSuccessful()
        ->assertViewIs('mobile.preferences')
        ->assertSee('Accessibility')
        ->assertSee('Bone-Conduction Eyewear Volume')
        ->assertSee('Pocket Clicker Sync')
        ->assertSee('BLE fallback');

    $this->get(route('app.session'))
        ->assertSuccessful()
        ->assertViewIs('mobile.session')
        ->assertSee('Private Audio Active • Screen Hidden')
        ->assertSee('EYEWEAR VOL 65%')
        ->assertSee('POCKET CLICKER · 3-DOT BACKUP')
        ->assertSee('Cancel Transaction');

    $this->get(route('app.authorization'))
        ->assertSuccessful()
        ->assertViewIs('mobile.authorization')
        ->assertSee('Confirming')
        ->assertSee('STEP 02 / 03 — ZKP HANDSHAKE')
        ->assertSee('Zero PINs transmitted');

    $this->get(route('app.receipt'))
        ->assertSuccessful()
        ->assertViewIs('mobile.receipt')
        ->assertSee('AUDIO RECEIPT')
        ->assertSee('Cash Withdrawal Authorized')
        ->assertSee('Yes (Vol 65%)');
});

it('validates and persists eyewear and pocket clicker preferences across screens', function (): void {
    $token = 'soniczk-test-token';

    $this->withSession(['_token' => $token])
        ->post(route('app.preferences.update'), [
            '_token' => $token,
            'auth_method' => 'invalid-method',
            'spatial_direction' => 'center',
            'eyewear_volume' => 150,
            'clicker_volume' => -5,
        ])
        ->assertSessionHasErrors(['auth_method', 'eyewear_volume', 'clicker_volume']);

    $this->withSession(['_token' => $token])
        ->post(route('app.preferences.update'), [
            '_token' => $token,
            'auth_method' => 'clicker',
            'spatial_direction' => 'left',
            'ble_fallback' => '0',
            'eyewear_volume' => 30,
            'clicker_enabled' => '1',
            'clicker_volume' => 25,
        ])
        ->assertRedirect(route('app.preferences'))
        ->assertSessionHas('status', 'Preferences saved.');

    $this->get(route('app.ready'))
        ->assertSee('• 85% · Vol 30%')
        ->assertSee('• Active · Vol 25%')
        ->assertSee('data-eyewear-volume="30"', false)
        ->assertSee('data-clicker-volume="25"', false);

    $this->get(route('app.session'))
        ->assertSee('EYEWEAR VOL 30%')
        ->assertSee('CUE VOL 25%');

    $this->get(route('app.receipt'))
        ->assertSee('Yes (Vol 30%)');

    $this->withSession(['_token' => $token])
        ->post(route('app.preferences.update'), [
            '_token' => $token,
            'auth_method' => 'fingerprint',
            'spatial_direction' => 'center',
            'ble_fallback' => '1',
            'eyewear_volume' => 0,
            'clicker_enabled' => '0',
            'clicker_volume' => 40,
        ])
        ->assertRedirect(route('app.preferences'));

    $this->get(route('app.ready'))
        ->assertSee('• Standby')
        ->assertSee('data-clicker-enabled="0"', false);

    $this->get(route('app.session'))
        ->assertSee('POCKET CLICKER · STANDBY');

    $this->get(route('app.receipt'))
        ->assertSee('Muted (0%)');
});

it('updates selected amount, generates a fresh nullifier, and supports cancellation', function (): void {
    $token = 'soniczk-test-token';

    $this->withSession(['_token' => $token])
        ->post(route('app.session.select'), [
            '_token' => $token,
            'zone' => 'invalid',
        ])
        ->assertSessionHasErrors(['zone']);

    $this->withSession(['_token' => $token])
        ->post(route('app.session.select'), [
            '_token' => $token,
            'zone' => 'center',
        ])
        ->assertRedirect(route('app.authorization'));

    $this->get(route('app.authorization'))
        ->assertSee('Rp 300.000');

    $this->withSession(['_token' => $token])
        ->post(route('app.authorization.verify'), [
            '_token' => $token,
        ])
        ->assertRedirect(route('app.receipt'));

    $this->get(route('app.receipt'))
        ->assertSuccessful()
        ->assertSee('Rp 300.000')
        ->assertDontSee('7B4C…92E1');

    $this->withSession(['_token' => $token])
        ->post(route('app.session.cancel'), [
            '_token' => $token,
        ])
        ->assertRedirect(route('app.ready'));

    $this->get(route('app.receipt'))
        ->assertSee('Rp 500.000');
});
