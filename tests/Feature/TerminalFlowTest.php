<?php

declare(strict_types=1);

it('renders the three desktop ATM terminal screens across dedicated routes', function (): void {
    $this->get(route('terminal.idle'))
        ->assertSuccessful()
        ->assertViewIs('terminal.idle')
        ->assertSee('ATM-SMD-04 • SONIC-ZK ENABLED')
        ->assertSee('Tap Smartphone')
        ->assertSee('READY TO DETECT')
        ->assertSee('NFC READER');

    $this->get(route('terminal.privacy'))
        ->assertSuccessful()
        ->assertViewIs('terminal.privacy')
        ->assertSee('PRIVACY MODE')
        ->assertSee('Continue on')
        ->assertSee('SESSION LOCKED — INPUT ROUTED TO USER DEVICE')
        ->assertSee('TERMINAL INPUT DISABLED');

    $this->get(route('terminal.dispense'))
        ->assertSuccessful()
        ->assertViewIs('terminal.dispense')
        ->assertSee('CASH DISPENSE')
        ->assertSee('Verified. Take your')
        ->assertSee('7B4C…92E1')
        ->assertSee('COLLECTION READY');
});

it('displays the verified session nullifier on terminal dispense screen', function (): void {
    $token = 'soniczk-test-token';

    $this->withSession(['_token' => $token])
        ->post(route('app.authorization.verify'), [
            '_token' => $token,
        ])
        ->assertRedirect(route('app.receipt'));

    $this->get(route('terminal.dispense'))
        ->assertSuccessful()
        ->assertSee('ZKP VERIFIED')
        ->assertDontSee('7B4C…92E1');
});
