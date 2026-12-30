<?php

declare(strict_types=1);

it('renders the SONIC-ZK landing page with hero metrics and accessibility landmarks', function (): void {
    $response = $this->get(route('home'));

    $response->assertSuccessful()
        ->assertViewIs('home')
        ->assertSee('SONIC-ZK')
        ->assertSee('WISE – World Ideas for Student Essay')
        ->assertSee('Lewati ke konten utama')
        ->assertSee('id="main-content"', false)
        ->assertSee('aria-live="polite"', false)
        ->assertSee('≥ 2,2 Miliar')
        ->assertSee('43,3 Juta')
        ->assertSee('0 PIN');
});

it('renders the synchronized five-screen mobile companion and three-screen terminal prototype', function (): void {
    $response = $this->get(route('home'));

    $response->assertSuccessful()
        ->assertSee('Ready to tap.')
        ->assertSee('Accessibility')
        ->assertSee('Private Audio Active • Screen Hidden')
        ->assertSee('Confirming ownership privately')
        ->assertSee('Cash Withdrawal Authorized')
        ->assertSee('ATM-SMD-04')
        ->assertSee('Tap Smartphone to Begin')
        ->assertSee('Continue on your device.')
        ->assertSee('Verified. Take your cash below.')
        ->assertSee('7B4C…92E1');
});

it('includes honest conceptual caveats, figures, tables, roadmap, SDGs, and all 27 references', function (): void {
    $response = $this->get(route('home'));

    $response->assertSuccessful()
        ->assertSee('Purwarupa Konseptual')
        ->assertSee('GAMBAR 1')
        ->assertSee('GAMBAR 2')
        ->assertSee('GAMBAR 3')
        ->assertSee('Alur Interaksi dan Cakupan Pengamatan Orang di Sekitar')
        ->assertSee('Perbandingan SONIC-ZK dengan Metode Pembayaran Aksesibel yang Ada')
        ->assertSee('Daftar Ancaman, Mitigasi Desain, dan Risiko yang Masih Harus Diuji')
        ->assertSee('SDG 8 · Target 8.10')
        ->assertSee('SDG 10 · Target 10.2')
        ->assertSee('SDG 9 · Target 9.c')
        ->assertSee('DAFTAR REFERENSI (27 SUMBER)')
        ->assertSee('Akanda, M. M. R. R.')
        ->assertSee('World Health Organization. (2023, 10 Agustus)');
});
