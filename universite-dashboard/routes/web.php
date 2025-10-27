<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\Auth\RegisterController;

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');


Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login']);

// Route de logout
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard - accessible uniquement aux utilisateurs authentifiés
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');


    // Gestion des étudiants (CRUD basique)
    Route::get('/students', [StudentController::class, 'index']);       // Liste des étudiants (json)
    Route::post('/students', [StudentController::class, 'store']);      // Ajouter un étudiant
    Route::put('/students/{ine}', [StudentController::class, 'update']);  // modifier étudiant
    Route::delete('/students/{ine}', [StudentController::class, 'destroy']); // supprimer étudiant
    Route::post('/update-student', [StudentController::class, 'update']);

    // Ajouter une note à un étudiant
    Route::post('/students/{id}/notes', [StudentController::class, 'addNote']);

    // Statistiques (json)
    Route::get('/stats', [DashboardController::class, 'stats']);

    // Donnée genre
    Route::get('/gender-stats', [DashboardController::class, 'genderStats']);
    //Nombre
    Route::get('/stats/gender-counts', [DashboardController::class, 'genderCounts']);

    Route::get('/notes', [StudentController::class, 'getNotes'])->middleware('auth');

    
   Route::get('/students/{ine}/full', [StudentController::class, 'getStudentWithNotes']);


});
