<?php

namespace App\Http\Controllers;

use App\Models\Test;
use App\Models\Candidate;
use Illuminate\Http\Request;
use App\Models\TestAssignment;

class DashboardController extends Controller
{
    public function index()
    {
        $candidates = Candidate::all();
        $total_tests = Test::count();
        $total_assignments = TestAssignment::count();
        $completed_tests = TestAssignment::where('status', 'finished')->count();

        return view('dashboard', compact('candidates', 'total_tests', 'total_assignments', 'completed_tests'));
    }
}
