<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\EtudiantController;

Route::get('/inscription', [EtudiantController::class, 'index'])->name('inscription');
Route::post('/ajouter-etudiant', [EtudiantController::class, 'store'])->name('etudiant.store');

