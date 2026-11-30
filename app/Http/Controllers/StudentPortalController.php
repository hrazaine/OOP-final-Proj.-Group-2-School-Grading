<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\User;
use App\Services\GradeCalculator;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function assessments(): View
    {
        $user = $this->currentUser();
        $assessments = $user->assignedAssessments()
            ->with(['grades' => fn ($query) => $query->where('user_id', $user->id)])
            ->orderBy('assessment_date')
            ->orderBy('title')
            ->get();

        return view('student.assessments', compact('assessments'));
    }

    public function grades(GradeCalculator $calculator): View
    {
        $user = $this->currentUser();
        $grades = Grade::with('assessment')
            ->where('user_id', $user->id)
            ->latest()
            ->get();
        $average = $calculator->average($grades);
        $gradePercentages = $grades->mapWithKeys(
            fn (Grade $grade): array => [$grade->id => $calculator->percentage($grade)]
        );

        return view('student.grades', compact('grades', 'average', 'gradePercentages'));
    }

    private function currentUser(): User
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        return $user;
    }
}
