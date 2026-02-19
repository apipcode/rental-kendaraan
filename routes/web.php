<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('vehicles.index');
});

Route::resource('vehicles', \App\Http\Controllers\VehicleController::class);
