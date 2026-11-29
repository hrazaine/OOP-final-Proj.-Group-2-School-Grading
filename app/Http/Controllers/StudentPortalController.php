<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function assessments(): View
    {
        $assessments = auth()->user()->assignedAssessments()
            ->with(['grades' => fn ($query) => $query->where('user_id', auth()->id())])
            ->orderBy('assessment_date')
            ->orderBy('title')
            ->get();

        return view('student.assessments', compact('assessments'));
    }

    public function grades(): View
    {
        $grades = Grade::with('assessment')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
        $scoredGrades = $grades->filter(fn (Grade $grade) => $grade->score !== null && $grade->assessment);
        $average = $scoredGrades->isEmpty() ? null : $scoredGrades->avg(
            fn (Grade $grade) => ($grade->score / $grade->assessment->max_score) * 100
        );

        return view('student.grades', compact('grades', 'average'));
    }
}
