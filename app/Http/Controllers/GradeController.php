<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(): View
    {
        $user = $this->currentUser();
        $gradeQuery = Grade::with(['user', 'assessment']);
        if ($user->isTeacher()) {
            $gradeQuery->whereHas('assessment', fn (Builder $query) => $query->where('user_id', $user->id));
        }
        $grades = $gradeQuery->latest()->paginate(15);
        $students = User::where('role', 'student')->orderBy('name')->get();
        $assessmentQuery = Assessment::query();
        if ($user->isTeacher()) {
            $assessmentQuery->where('user_id', $user->id);
        }
        $assessments = $assessmentQuery->orderBy('title')->get();

        return view('Grades.index', compact('grades', 'students', 'assessments'));
    }

    public function reports(Request $request): View
    {
        $user = $this->currentUser();
        $assessmentId = $request->integer('assessment_id') ?: null;
        $assessmentQuery = Assessment::query();
        if ($user->isTeacher()) {
            $assessmentQuery->where('user_id', $user->id);
        }
        $assessments = $assessmentQuery->orderBy('title')->get();
        if ($assessmentId && ! $assessments->contains('id', $assessmentId)) {
            abort(404);
        }
        $students = User::where('role', 'student')->orderBy('name')->get();
        $gradeQuery = Grade::with(['user', 'assessment']);
        $studentGradeQuery = Grade::with('assessment')->whereNotNull('score');
        if ($user->isTeacher()) {
            $gradeQuery->whereHas('assessment', fn (Builder $query) => $query->where('user_id', $user->id));
            $studentGradeQuery->whereHas('assessment', fn (Builder $query) => $query->where('user_id', $user->id));
        }
        if ($assessmentId) {
            $gradeQuery->where('assessment_id', $assessmentId);
        }
        $grades = $gradeQuery->get();
        $studentGrades = $studentGradeQuery->get()->groupBy('user_id');

        $summaries = $students->map(function (User $student) use ($studentGrades) {
            $records = $studentGrades->get($student->id, collect());
            $percentages = $records->filter(fn (Grade $grade) => $grade->assessment && $grade->assessment->max_score > 0)
                ->map(fn (Grade $grade) => ($grade->score / $grade->assessment->max_score) * 100);
            $average = $percentages->isNotEmpty() ? $percentages->avg() : null;

            return [
                'student' => $student,
                'count' => $records->count(),
                'earned' => $records->sum('score'),
                'possible' => $records->sum(fn (Grade $grade) => $grade->assessment?->max_score ?? 0),
                'average' => $average,
                'status' => $average === null ? 'No grades' : ($average >= 75 ? 'Passing' : 'Failing'),
            ];
        });

        return view('Grades.reports', compact('assessments', 'assessmentId', 'grades', 'summaries'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->currentUser();
        $assessmentRule = $user->isTeacher()
            ? 'exists:assessments,id,user_id,'.$user->id
            : 'exists:assessments,id';

        $validated = $request->validate([
            'assessment_id' => ['required', $assessmentRule],
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'student'),
                Rule::unique('grades')
                    ->where('assessment_id', $request->assessment_id),
            ],
            'score' => ['required', 'numeric', 'min:0'],
        ]);

        $assessment = Assessment::findOrFail(
            $validated['assessment_id']
        );

        if ($validated['score'] > $assessment->max_score) {
            return back()
                ->withErrors([
                    'score' => 'The score cannot exceed the maximum score.',
                ])
                ->withInput();
        }

        abort_unless(
            $assessment->students()->where('users.id', $validated['user_id'])->exists(),
            422,
            'This student is not assigned to the selected assessment.'
        );

        Grade::create($validated);

        return redirect()
            ->route('grades.index')
            ->with('success', 'Student grade saved successfully!');
    }

    public function update(Request $request, Grade $grade): RedirectResponse
    {
        $this->authorizeGrade($grade);
        $validated = $request->validate([
            'score' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validated['score'] > $grade->assessment->max_score) {
            return back()->withErrors(['score' => 'The score cannot exceed the maximum score.'])->withInput();
        }

        $grade->update($validated);

        return redirect()->route('grades.index')->with('success', 'Student grade updated successfully.');
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        $this->authorizeGrade($grade);
        $grade->delete();

        return redirect()
            ->route('grades.index')
            ->with('success', 'Grade deleted successfully!');
    }

    private function authorizeGrade(Grade $grade): void
    {
        $user = $this->currentUser();
        abort_unless(
            $user->isAdmin() || ($grade->assessment && (int) $grade->assessment->user_id === $user->id),
            403
        );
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
