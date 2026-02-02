<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestAssignment;

/**
 * TestSessionController
 * 
 * Handles test initialization
 * - Start test via token (public access)
 * - Redirects to first question for step-by-step flow
 * - Timing: started_at + duration_minutes
 */
class TestSessionController extends Controller
{
    /**
     * Initialize test and redirect to first question
     * 
     * @param string $token Unique test assignment token
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function start(string $token)
    {
        $assignment = TestAssignment::with(['test', 'candidate'])
            ->where('token', $token)
            ->firstOrFail();

        // Check if already finished
        if ($assignment->status === 'finished') {
            abort(403, 'Ce test a déjà été complété.');
        }

        // First access: start test with current time
        if ($assignment->status === 'pending') {
            $assignment->update([
                'status'     => 'started',
                'started_at' => now(),
            ]);
        }

        // Redirect to first question
        return redirect()->route('test.question', [$assignment->id, 1]);
    }
}
