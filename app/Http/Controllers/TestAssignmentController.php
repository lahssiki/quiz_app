<?php

namespace App\Http\Controllers;

use App\Models\Test;
use App\Models\User;
use App\Models\Candidate;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\TestAssignment;
use App\Mail\TestInvitationMail;
use Illuminate\Support\Facades\Mail;

class TestAssignmentController extends Controller
{

    public function index(Test $test)
    {
        $assignments = $test->assignments()
            ->with('candidate', 'test')
            ->select('test_assignments.*')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.tests.assignments', compact('test', 'assignments'));
    
    }
    public function create()
    {
        $candidateFinishedTests = TestAssignment::whereIn('status', ['finished', 'completed'])
            ->get(['candidate_id', 'test_id'])
            ->groupBy('candidate_id')
            ->map(function ($items) {
                return $items->pluck('test_id')->unique()->values();
            });

        return view('admin.assign-tests.create', [
            'tests' => Test::orderBy('name')->get(),
            'candidates' => Candidate::orderBy('prenom')->get(),
            'candidateFinishedTests' => $candidateFinishedTests,
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'test_id' => 'required|exists:tests,id',
            'candidates' => 'required|array',
            'candidates.*' => 'exists:candidates,id',
            'scheduled_at' => 'required|date',
        ]);
        foreach ($request->candidates as $candidateId) {

    $assignment = TestAssignment::create([
        'test_id' => $request->test_id,
        'candidate_id' => $candidateId,
        'scheduled_at' => $request->scheduled_at,
        'token' => Str::uuid(),
        'status' => 'pending',
    ]);

    // 📧 Convocation mail
    Mail::to($assignment->candidate->email)
        ->send(new TestInvitationMail($assignment));

    $assignment->update([
        'confirmation_sent' => true,
    ]);
}

        return back()->with('success', 'Test assigné avec succès.');
    }
    
}
