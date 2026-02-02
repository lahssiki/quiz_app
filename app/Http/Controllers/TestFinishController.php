<?php

namespace App\Http\Controllers;

use App\Models\TestAnswer;
use Illuminate\Http\Request;
use App\Models\TestAssignment;

/**
 * TestFinishController
 * 
 * Handles test completion and scoring:
 * - Calculates final score based on TOTAL questions (not just answered)
 * - Unanswered questions count as 0 points
 * - Updates assignment status to 'finished'
 * - Displays results to candidate
 */
class TestFinishController extends Controller
{
    /**
     * Finish test and calculate score
     * 
     * Score Calculation:
     * - Gets total questions from test category
     * - Gets correct answers from TestAnswer table
     * - Score = (correct answers / total questions) * 100
     * - Unanswered questions contribute 0 to the score
     * 
     * @param TestAssignment $assignment The test assignment to finish
     * @return \Illuminate\View\View Results page with score
     */
    public function finish(TestAssignment $assignment)
    {
        // sécurité
        if ($assignment->status !== 'started') {
            return view('tests.status', [
                'type' => 'info',
                'title' => 'examen terminé',
                'message' => 'Vous avez déjà terminé cet examen.'
            ]);
        }

        // Get all questions for this test
        $totalQuestions = $assignment->test->category?->question->count() ?? 0;
        
        if ($totalQuestions === 0) {
            return view('tests.status', [
                'type' => 'error',
                'title' => 'Erreur',
                'message' => 'Aucune question trouvée pour ce test.'
            ]);
        }

        // Get all answers submitted by candidate
        $testAnswers = TestAnswer::where('test_assignment_id', $assignment->id)->get();
        
        // Count correct answers (unanswered questions count as 0)
        $correctAnswers = $testAnswers->where('is_correct', true)->count();

        // Calculate score: correct answers / TOTAL questions in test
        // Not just answered questions
        $score = round(($correctAnswers / $totalQuestions) * 100, 2);

        // Update assignment with final status and score
        $assignment->update([
            'status' => 'finished',
            'finished_at' => now(),
            'score' => $score,
        ]);

        return view('tests.status', [
            'type' => 'success',
            'title' => 'Examen terminé',
            'message' => 'Merci d\'avoir passé le test. Votre score: ' . $score . '%'
        ]);
    }
}
