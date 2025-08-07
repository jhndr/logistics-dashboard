<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProximityAlertController;

Route::get('/', function () {
    return redirect('/proximity-form');
});

Route::get('/proximity-form', function () {
    return view('dashboard.form');
});

Route::post('/check-proximity', [ProximityAlertController::class, 'checkProximity'])
    ->name('check.proximity');

Route::get('/proximity-logs', [ProximityAlertController::class, 'showLogs'])
    ->name('proximity.logs');
