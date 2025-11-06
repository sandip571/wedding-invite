<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InviteController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [InviteController::class, 'showForm'])->name('invite.form');
Route::post('/', [InviteController::class, 'submitForm'])->name('invite.submit');
Route::get('/card', [InviteController::class, 'showCard'])->name('invite.card');
Route::get('/qr', [InviteController::class, 'showQr'])->name('invite.qr');