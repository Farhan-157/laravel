<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill; // Pastikan kamu sudah punya model Skill

class SkillController extends Controller
{
    // Menampilkan halaman profil
    public function index() {
        $skills = Skill::all(); // Mengambil semua data dari tabel skills
        return view('profil', compact('skills'));
    }

    // Menyimpan skill ke database
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Skill::create([
            'name' => $request->name
        ]);

        return redirect()->back(); // Kembali ke halaman sebelumnya
    }

    // Menghapus skill dari database
    public function destroy($id) {
        $skill = Skill::findOrFail($id);
        $skill->delete();

        return redirect()->back();
    }
}