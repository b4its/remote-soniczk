<?php

use App\Http\Controllers\MobileAppController;
use Illuminate\Support\Facades\Route;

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
