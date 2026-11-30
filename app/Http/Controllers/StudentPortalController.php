<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\User;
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

    public function grades(): View
    {
        $user = $this->currentUser();
        $grades = Grade::with('assessment')
            ->where('user_id', $user->id)
            ->latest()
            ->get();
        $scoredGrades = $grades->filter(
            fn (Grade $grade): bool => $grade->score !== null
                && $grade->assessment !== null
                && (float) $grade->assessment->max_score > 0
        );
        $average = $scoredGrades->isEmpty() ? null : $scoredGrades->avg(
            fn (Grade $grade): float => ((float) $grade->score / (float) $grade->assessment->max_score) * 100
        );

        return view('student.grades', compact('grades', 'average'));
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
