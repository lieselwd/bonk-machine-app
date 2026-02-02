<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('bonkmachine', status: 301);
});

Route::get('/bonkmachine', \App\Livewire\Bonkmachine::class)->name('bonkmachine');
