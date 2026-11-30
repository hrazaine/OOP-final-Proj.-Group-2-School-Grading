<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\User;
use App\Services\GradeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(GradeService $gradeService): View
    {
        return view('Grades.index', $gradeService->indexData($this->currentUser()));
    }

    public function reports(Request $request, GradeService $gradeService): View
    {
        $assessmentId = $request->integer('assessment_id') ?: null;

        return view('Grades.reports', $gradeService->reportData($this->currentUser(), $assessmentId));
    }

    public function store(Request $request, GradeService $gradeService): RedirectResponse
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
                Rule::unique('grades')->where('assessment_id', $request->assessment_id),
            ],
            'score' => ['required', 'numeric', 'min:0'],
        ]);

        $gradeService->create($user, $validated);

        return redirect()
            ->route('grades.index')
            ->with('success', 'Student grade saved successfully!');
    }

    public function update(Request $request, Grade $grade, GradeService $gradeService): RedirectResponse
    {
        $validated = $request->validate([
            'score' => ['required', 'numeric', 'min:0'],
        ]);

        $gradeService->update($this->currentUser(), $grade, $validated['score']);

        return redirect()->route('grades.index')->with('success', 'Student grade updated successfully.');
    }

    public function destroy(Grade $grade, GradeService $gradeService): RedirectResponse
    {
        $gradeService->delete($this->currentUser(), $grade);

        return redirect()
            ->route('grades.index')
            ->with('success', 'Grade deleted successfully!');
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
