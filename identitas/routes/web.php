<?php

use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

// Menampilkan profil dan daftar skill
Route::get('/', [SkillController::class, 'index']);

// Menambah skill baru
Route::post('/skill', [SkillController::class, 'store']);

// Menghapus skill
Route::delete('/skill/{id}', [SkillController::class, 'destroy']);