<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index()
    {
        return view('inscription');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'postnom' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
        ]);

        Etudiant::create($validated);

        return redirect()->route('inscription')->with('success', 'Étudiant ajouté avec succès.');
    }
}
