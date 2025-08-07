<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\WhatsAppController;
Route::get('/', function () {
    return view('home');
});

Route::post('send-message',[WhatsAppController::class,'sendMessage'])->name('home-send-message');
