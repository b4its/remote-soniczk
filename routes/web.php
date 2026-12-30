<?php

use App\Http\Controllers\MobileAppController;
use App\Http\Controllers\RemoteLinkController;
use App\Http\Controllers\TerminalController;
use App\Http\Controllers\TtsController;
use Illuminate\Support\Facades\Route;

Route::post('/tts', [TtsController::class, 'synthesize'])->name('tts.synthesize');

Route::controller(MobileAppController::class)->group(function (): void {
    Route::get('/', 'ready')->name('app.ready');
    Route::get('/preferences', 'preferences')->name('app.preferences');
    Route::post('/preferences', 'updatePreferences')->name('app.preferences.update');
    Route::get('/session', 'session')->name('app.session');
    Route::post('/session/select-zone', 'selectZone')->name('app.session.select');
    Route::post('/session/cancel', 'cancelSession')->name('app.session.cancel');
    Route::get('/authorization', 'authorization')->name('app.authorization');
    Route::post('/authorization/verify', 'verifyAuthorization')->name('app.authorization.verify');
    Route::get('/receipt', 'receipt')->name('app.receipt');
});

Route::prefix('remote')->controller(RemoteLinkController::class)->group(function (): void {
    Route::post('/pair-code', 'pairWithCode')->name('remote.pair.code');
    Route::post('/pair-credentials', 'pairWithCredentials')->name('remote.pair.credentials');
    Route::post('/quick-login', 'quickLogin')->name('remote.quick-login');
    Route::post('/register', 'register')->name('remote.register');
    Route::post('/biometrics/challenge', 'biometricsChallenge')->name('remote.biometrics.challenge');
    Route::post('/biometrics/verify', 'biometricsVerify')->name('remote.biometrics.verify');
    Route::post('/biometrics/enroll', 'biometricsEnroll')->name('remote.biometrics.enroll');
    Route::post('/disconnect', 'disconnect')->name('remote.disconnect');
    Route::get('/open-bank', 'openBank')->name('remote.open-bank');
    Route::get('/snapshot', 'snapshot')->name('remote.snapshot');
    Route::post('/command', 'command')->name('remote.command');
    Route::post('/transfers/initiate', 'initiateTransfer')->name('remote.transfers.initiate');
    Route::post('/transfers/{transferId}/authorize', 'authorizeTransfer')->name('remote.transfers.authorize');
    Route::post('/transfers/{transferId}/cancel', 'cancelTransfer')->name('remote.transfers.cancel');
});

Route::prefix('terminal')->controller(TerminalController::class)->group(function (): void {
    Route::get('/', 'idle')->name('terminal.idle');
    Route::get('/privacy', 'privacy')->name('terminal.privacy');
    Route::get('/dispense', 'dispense')->name('terminal.dispense');
});
