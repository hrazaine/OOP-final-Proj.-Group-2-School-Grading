<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(): View
    {
        $grades = Grade::with(['user', 'assessment'])->latest()->paginate(15);
        $students = User::where('role', 'student')->orderBy('name')->get();
        $assessments = Assessment::orderBy('title')->get();

        return view('Grades.index', compact('grades', 'students', 'assessments'));
    }

    public function reports(Request $request): View
    {
        $assessmentId = $request->integer('assessment_id') ?: null;
        $assessments = Assessment::orderBy('title')->get();
        $students = User::where('role', 'student')->orderBy('name')->get();
        $grades = Grade::with(['user', 'assessment'])
            ->when($assessmentId, fn ($query) => $query->where('assessment_id', $assessmentId))
            ->get();
        $studentGrades = Grade::with('assessment')
            ->whereNotNull('score')
            ->get()
            ->groupBy('user_id');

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'assessment_id' => ['required', 'exists:assessments,id'],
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

        if (
            $validated['score'] !== null &&
            $validated['score'] > $assessment->max_score
        ) {
            return back()
                ->withErrors([
                    'score' => 'The score cannot exceed the maximum score.',
                ])
                ->withInput();
        }

        Grade::create($validated);

        return redirect()
            ->route('grades.index')
            ->with('success', 'Student grade saved successfully!');
    }

    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'score' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validated['score'] > $grade->assessment->max_score) {
            return back()->withErrors(['score' => 'The score cannot exceed the maximum score.'])->withInput();
        }

        $grade->update($validated);

        return redirect()->route('grades.index')->with('success', 'Student grade updated successfully.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();

        return redirect()
            ->route('grades.index')
            ->with('success', 'Grade deleted successfully!');
    }
}
