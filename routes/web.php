<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ShipController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\CrewController;
use App\Http\Controllers\CargoController;
use App\Http\Controllers\ShipmentController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('clients', ClientController::class);
Route::resource('ships', ShipController::class);
Route::resource('ports', PortController::class);
Route::resource('crew', CrewController::class);
Route::resource('cargo', CargoController::class);
Route::resource('shipments', ShipmentController::class);
