<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;

Route::get('/', function () {
    return view('welcome');
});

// Route GET pour afficher le formulaire
Route::get('/etudiants/create', [EtudiantController::class, 'create'])->name('etudiants.create');

// Route POST pour traiter le formulaire 
Route::post('/etudiants', [EtudiantController::class, 'store'])->name('etudiants.store');