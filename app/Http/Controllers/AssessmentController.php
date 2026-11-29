<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function index(string $type): View
    {
        $user = $this->currentUser();
        $type = ucfirst($type);
        $query = Assessment::with(['user', 'students'])->where('type', $type);
        if ($user->isTeacher()) {
            $query->where('user_id', $user->id);
        }
        $assessments = $query
            ->latest('assessment_date')
            ->latest('id')
            ->get();
        $students = User::where('role', 'student')->orderBy('name')->get();

        return view('assessments.index', compact('type', 'assessments', 'students'));
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $type = ucfirst($type);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'max_score' => ['required', 'numeric', 'gt:0'],
            'assessment_date' => ['nullable', 'date'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', Rule::exists('users', 'id')->where('role', 'student')],
        ]);

        $studentIds = $this->studentIdsFrom($validated);
        unset($validated['student_ids']);
        $user = $this->currentUser();

        DB::transaction(function () use ($validated, $type, $studentIds, $user) {
            $assessmentData = array_merge($validated, [
                'user_id' => $user->id,
                'type' => $type,
            ]);
            $assessment = Assessment::create($assessmentData);
            $assessment->students()->sync($studentIds);
        });

        return redirect()
            ->route('assessments.index', ['type' => strtolower($type)])
            ->with('success', $type.' added successfully.');
    }

    public function update(Request $request, Assessment $assessment): RedirectResponse
    {
        $this->authorizeAssessment($assessment);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'max_score' => ['required', 'numeric', 'gt:0'],
            'assessment_date' => ['nullable', 'date'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', Rule::exists('users', 'id')->where('role', 'student')],
        ]);

        $studentIds = $this->studentIdsFrom($validated);
        unset($validated['student_ids']);
        if ($assessment->grades()->where('score', '>', $validated['max_score'])->exists()) {
            return back()->withErrors([
                'max_score' => 'The maximum points cannot be lower than a score already recorded.',
            ])->withInput();
        }

        DB::transaction(function () use ($assessment, $validated, $studentIds) {
            $assessment->update($validated);
            $assessment->students()->sync($studentIds);
        });

        return redirect()
            ->route('assessments.index', ['type' => strtolower($assessment->type)])
            ->with('success', $assessment->type.' updated successfully.');
    }

    public function destroy(Assessment $assessment): RedirectResponse
    {
        $this->authorizeAssessment($assessment);
        $type = strtolower($assessment->type);
        $assessment->delete();

        return redirect()
            ->route('assessments.index', ['type' => $type])
            ->with('success', ucfirst($type).' deleted successfully.');
    }

    private function authorizeAssessment(Assessment $assessment): void
    {
        $user = $this->currentUser();
        abort_unless($user->isAdmin() || (int) $assessment->user_id === $user->id, 403);
    }

    private function currentUser(): User
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        return $user;
    }

    /** @param array<string, mixed> $validated
     *  @return array<int, int>
     */
    private function studentIdsFrom(array $validated): array
    {
        $studentIds = $validated['student_ids'] ?? [];
        if (! is_array($studentIds)) {
            return [];
        }

        return array_map(static fn ($studentId): int => (int) $studentId, $studentIds);
    }
}
