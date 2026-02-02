<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use App\Models\TestAnswer;
use Illuminate\Http\Request;
use App\Models\TestAssignment;

/**
 * TestQuestionController
 * 
 * Handles question-by-question test flow
 * - Display single question with answer options
 * - Save answer when moving to next question
 * - Redirect to finish when all questions answered
 */
class TestQuestionController extends Controller
{
    /**
     * Display a single question
     * 
     * @param TestAssignment $assignment The test assignment
     * @param int $index Question number (1-based)
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function show(TestAssignment $assignment, int $index)
    {
        // Security: verify test has been started
        if ($assignment->status !== 'started') {
            return redirect()->route('test.start', $assignment->token);
        }

        $test = $assignment->test;

        // Get all questions in test
        $allQuestions = $test->category?->question ?? [];
        $totalQuestions = $allQuestions->count();

        if ($totalQuestions === 0) {
            abort(404, 'Aucune question trouvée');
        }

        // Check if index is valid
        if ($index < 1 || $index > $totalQuestions) {
            return redirect()->route('test.finish', $assignment);
        }

        // Calculate remaining time
        $endTime = $assignment->started_at->addMinutes($test->duration_minutes);
        $remainingSeconds = now()->diffInSeconds($endTime, false);

        // Time exceeded
        if ($remainingSeconds <= 0) {
            return redirect()->route('test.finish', $assignment);
        }

        // Get current question (by position in category, not ID)
        $question = $allQuestions[$index - 1];
        
        if (!$question) {
            return redirect()->route('test.finish', $assignment);
        }

        $category = $test->category;

        return view('tests.question', compact(
            'assignment',
            'question',
            'category',
            'index',
            'totalQuestions',
            'remainingSeconds'
        ));
    }

    /**
     * Submit answer to current question
     * 
     * Validates:
     * - Test is still in progress
     * - Time not exceeded
     * - Answer was provided
     * 
     * Then redirects to next question or finish page
     * 
     * @param Request $request Answer form data
     * @param TestAssignment $assignment The test assignment
     * @param int $index Current question number
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submit(Request $request, TestAssignment $assignment, int $index)
    {
        // Security: verify test status
        if ($assignment->status !== 'started') {
            return redirect()->route('test.start', $assignment->token);
        }

        $test = $assignment->test;

        // Check time limit
        $endTime = $assignment->started_at->addMinutes($test->duration_minutes);
        if (now()->greaterThan($endTime)) {
            return redirect()->route('test.finish', $assignment);
        }

        // Get all questions
        $allQuestions = $test->category?->question ?? [];
        $totalQuestions = $allQuestions->count();

        // Validate index
        if ($index < 1 || $index > $totalQuestions) {
            return redirect()->route('test.finish', $assignment);
        }

        // Get current question
        $question = $allQuestions[$index - 1];

        if (!$question) {
            return redirect()->route('test.finish', $assignment);
        }

        // Validate answer was provided
        $answerId = $request->input('answer');
        if (!$answerId) {
            return back()->withErrors([
                'answer' => 'Veuillez sélectionner une réponse.'
            ])->withInput();
        }

        // Find answer and verify it exists for this question
        $answer = Answer::where('id', $answerId)
            ->where('question_id', $question->id)
            ->first();

        if (!$answer) {
            return back()->withErrors([
                'answer' => 'Réponse invalide.'
            ])->withInput();
        }

        // Save answer
        TestAnswer::updateOrCreate(
            [
                'test_assignment_id' => $assignment->id,
                'question_id' => $question->id,
            ],
            [
                'answer_id' => $answerId,
                'is_correct' => $answer->is_correct,
            ]
        );

        // If last question, finish test
        if ($index >= $totalQuestions) {
            return redirect()->route('test.finish', $assignment);
        }

        // Otherwise, go to next question
        return redirect()->route('test.question', [
            'assignment' => $assignment->id,
            'index' => $index + 1
        ]);
    }
}
