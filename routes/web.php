<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\TestController;
use App\Http\Controllers\TestFinishController;
use App\Http\Controllers\TestSessionController;
use App\Http\Controllers\TestQuestionController;
use App\Http\Controllers\TestAssignmentController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Guest (Candidat)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Page inscription candidat
    Route::get('/inscription', [CandidateController::class, 'create'])
        ->name('candidate.create');

    Route::post('/inscription', [CandidateController::class, 'store'])
        ->name('candidate.store');

    // Start test via token
    Route::get('/test/{token}', [TestSessionController::class, 'start'])
        ->name('test.start');

    // Question-by-question flow
    Route::get('/test/{assignment}/question/{index}', [TestQuestionController::class, 'show'])
        ->name('test.question');

    Route::post('/test/{assignment}/question/{index}', [TestQuestionController::class, 'submit'])
        ->name('test.question.submit');

    // Finish test (show results)
    Route::get('/test/{assignment}/finish', [TestFinishController::class, 'finish'])
        ->name('test.finish');
});

/*
|--------------------------------------------------------------------------
| Auth (Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Area
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Categories
    Route::resource('categories', CategoryController::class);

    // Tests
    Route::resource('tests', TestController::class);

    // Assign tests to candidates
    Route::get('assignments', [TestAssignmentController::class, 'create'])->name('assignments.create');
    Route::post('assignments', [TestAssignmentController::class, 'store'])->name('assignments.store');
    // assign-tests
    Route::get('assign-tests/create', [TestAssignmentController::class, 'create'])->name('assign-tests.create');
    Route::post('assign-tests', [TestAssignmentController::class, 'store'])->name('assign-tests.store');
    
    
    // Send test links to candidates
    Route::post('tests/{test}/send-links', [TestController::class, 'sendLinks'])
        ->name('tests.send-links');
    
    // Redirect GET to POST (for safety)
    Route::get('tests/{test}/send-links', function($test) {
        return redirect()->route('admin.tests.assignments', $test);
    });

    Route::get('tests/{test}/assignments', [TestAssignmentController::class, 'index'])
        ->name('tests.assignments');
    //
    
    Route::get('/tests/{category}/questions', [QuestionController::class, 'index'])->name('questions.index');
    Route::post('/tests/{category}/questions', [QuestionController::class, 'store'])->name('questions.store');

});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

