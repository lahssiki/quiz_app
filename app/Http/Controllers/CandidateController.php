<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Candidate;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    // Show form
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('candidates.create', compact('categories'));
    }
    // Store candidat
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:candidates,email',
            'telephone' => 'required|string|max:20',
            'category_id' => 'required|exists:categories,id',
        ]);

        $candidate = Candidate::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'category_id' => $request->category_id,
        ]);

        //
        // $candidate->assignTest($test_id);

        return redirect()->back()->with('success', 'Inscription réussie !');
    }
}
