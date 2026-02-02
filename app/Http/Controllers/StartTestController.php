<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\TestAssignment;

class StartTestController extends Controller
{
    public function start(string $token)
    {
        $assignment = TestAssignment::with('test')
            ->where('token', $token)
            ->first();

        if (!$assignment) {
            return view('tests.status', [
                'type' => 'error',
                'title' => 'Lien invalide',
                'message' => 'Le lien que vous avez utilisé est invalide.'
            ]);
        }

        if ($assignment->status === 'completed') {
            return view('tests.status', [
                'type' => 'info',
                'title' => 'Test déjà passé',
                'message' => 'Vous avez déjà passé ce test.'
            ]);
        }

        if (now()->lt($assignment->scheduled_at)) {
            return view('tests.status', [
                'type' => 'warning',
                'title' => 'Test non commencé',
                'message' => 'Le test commencera le ' . $assignment->scheduled_at->format('d/m/Y H:i')
            ]);
        }

        if ($assignment->status === 'pending') {
            $assignment->update([
                'status' => 'started',
                'started_at' => now(),
            ]);
        }

        return redirect()->route('test.question', [
            'assignment' => $assignment->id,
            'index' => 1
        ]);
    }
}
