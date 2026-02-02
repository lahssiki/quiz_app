<?php

namespace App\Http\Controllers\Admin;

use App\Models\Test;
use App\Models\Category;
use App\Mail\StartTestMail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class TestController extends Controller
{
    public function sendLinks(Test $test)
    {
        // Ne récupérer que les candidats qui n'ont PAS encore reçu le lien
        $assignments = $test->assignments()
            ->where('status', 'pending')
            ->where('reminder_sent', false)
            ->get();

        if ($assignments->isEmpty()) {
            return back()->with('warning', 'Tous les candidats ont déjà reçu le lien du test.');
        }

        $count = 0;
        foreach ($assignments as $assignment) {
            Mail::to($assignment->candidate->email)
                ->send(new StartTestMail($assignment));

            // Marquer le lien comme envoyé
            $assignment->update([
                'reminder_sent' => true
            ]);
            
            $count++;
        }

        return back()->with('success', "Lien du test envoyé à {$count} candidat(s).");
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tests = Test::with('category')->latest()->get();
        return view('admin.tests.index', compact('tests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.tests.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'category_id'      => 'required|exists:categories,id',
            'duration_minutes' => 'required|integer|min:1',
            'questions_count'  => 'required|integer|min:1',
        ]);

        Test::create($data);

        return redirect()
            ->route('admin.tests.index')
            ->with('success', 'Test créé avec succès');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Test $test)
    {
        $categories = Category::all();
        return view('admin.tests.edit', compact('test', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Test $test)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'category_id'      => 'required|exists:categories,id',
            'duration_minutes' => 'required|integer|min:1',
            'questions_count'  => 'required|integer|min:1',
        ]);

        $test->update($data);

        return redirect()
            ->route('admin.tests.index')
            ->with('success', 'Test mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Test $test)
    {
        $test->delete();

        return back()->with('success', 'Test supprimé');
    }
}
