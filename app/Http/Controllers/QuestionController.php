<?php

namespace App\Http\Controllers;

use App\Models\Test;
use App\Models\Category;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index(Category $category)
    {
        $category->load('question.answers');

        return view('admin.questions.index', compact('category'));
    }

    public function store(Request $request,  Category $category)
    {
        $request->validate([
            'question_text' => 'required|string',
            'answers'       => 'required|array|min:2',
            'correct'       => 'required',
        ]);

        $question = $category->question()->create([
            'question_text' => $request->question_text,
            'type' => 'single',
        ]);

        foreach ($request->answers as $index => $text) {
            $question->answers()->create([
                'answer_text' => $text,
                'is_correct'  => $index == $request->correct,
            ]);
        }

        return back()->with('success', 'Question ajoutée avec succès');
    }
}
