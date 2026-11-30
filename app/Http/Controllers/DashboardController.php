<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Grade;
use App\Models\User;
use App\Services\GradeCalculator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with live counts from the database.
     */
    public function __invoke(GradeCalculator $calculator): View
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        if ($user->isAdmin()) {
            $stats = [
                ['label' => 'Students', 'value' => User::where('role', 'student')->count()],
                ['label' => 'Teachers', 'value' => User::where('role', 'teacher')->count()],
                ['label' => 'Assessments', 'value' => Assessment::count()],
                ['label' => 'Grades recorded', 'value' => Grade::count()],
            ];
        } elseif ($user->isTeacher()) {
            $stats = [
                ['label' => 'My assessments', 'value' => Assessment::where('user_id', $user->id)->count()],
                [
                    'label' => 'Grades recorded',
                    'value' => Grade::whereHas('assessment', fn (Builder $query) => $query->where('user_id', $user->id))->count(),
                ],
            ];
        } elseif ($user->isStudent()) {
            $grades = $user->grades()->with('assessment')->whereNotNull('score')->get();
            $average = $calculator->average($grades);
            $stats = [
                ['label' => 'Assigned assessments', 'value' => $user->assignedAssessments()->count()],
                ['label' => 'Grades received', 'value' => $grades->count()],
                ['label' => 'Grade average', 'value' => $average === null ? '—' : number_format($average, 2).'%'],
            ];
        } else {
            abort(403);
        }

        return view('dashboard', compact('user', 'stats'));
    }
}
