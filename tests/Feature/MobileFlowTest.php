<?php

declare(strict_types=1);

it('renders the five SONIC-ZK mobile screens across their dedicated routes', function (): void {
    $this->get(route('app.ready'))
        ->assertSuccessful()
        ->assertViewIs('mobile.ready')
        ->assertSee('Ready to tap.')
        ->assertSee('Bone-Conduction Eyewear')
        ->assertSee('Pocket Clicker')
        ->assertSee('Test 3D Spatial Audio');

    $this->get(route('app.preferences'))
        ->assertSuccessful()
        ->assertViewIs('mobile.preferences')
        ->assertSee('Accessibility')
        ->assertSee('Phone Fingerprint')
        ->assertSee('BLE fallback');

    $this->get(route('app.session'))
        ->assertSuccessful()
        ->assertViewIs('mobile.session')
        ->assertSee('Private Audio Active • Screen Hidden')
        ->assertSee('AUDIO SIGNAL')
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
        ->assertSee('ZKP Verified');
});

it('validates and persists accessibility and security preferences', function (): void {
    $token = 'soniczk-test-token';

    $this->withSession(['_token' => $token])
        ->post(route('app.preferences.update'), [
            '_token' => $token,
            'auth_method' => 'invalid-method',
            'spatial_direction' => 'center',
        ])
        ->assertSessionHasErrors(['auth_method']);

    $this->withSession(['_token' => $token])
        ->post(route('app.preferences.update'), [
            '_token' => $token,
            'auth_method' => 'clicker',
            'spatial_direction' => 'left',
            'ble_fallback' => '0',
        ])
        ->assertRedirect(route('app.preferences'))
        ->assertSessionHas('status', 'Preferences saved.');

    $this->get(route('app.preferences'))
        ->assertSee('value="clicker"', false)
        ->assertSee('value="left"', false)
        ->assertSee('OFF');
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
