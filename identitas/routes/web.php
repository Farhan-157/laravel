<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Skill;

// Menampilkan halaman (Profil Statik + Skill dari Database)
Route::get('/', function () {
    $skills = Skill::all();
    return view('profil', compact('skills'));
});

// Simpan Skill Baru ke Database
Route::post('/skill', function (Request $request) {
    Skill::create(['name' => $request->name]);
    return redirect('/');
});

// Hapus Skill dari Database
Route::delete('/skill/{id}', function ($id) {
    Skill::findOrFail($id)->delete();
    return redirect('/');
});