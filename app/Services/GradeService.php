<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class GradeService
{
    public function __construct(private readonly GradeCalculator $calculator)
    {
    }

    /** @return array{grades: \Illuminate\Contracts\Pagination\LengthAwarePaginator, students: Collection, assessments: Collection} */
    public function indexData(User $user): array
    {
        $gradeQuery = Grade::with(['user', 'assessment']);
        $assessmentQuery = Assessment::query();

        if ($user->isTeacher()) {
            $gradeQuery->whereHas('assessment', fn (Builder $query) => $query->where('user_id', $user->id));
            $assessmentQuery->where('user_id', $user->id);
        }

        return [
            'grades' => $gradeQuery->latest()->paginate(15),
            'students' => User::where('role', 'student')->orderBy('name')->get(),
            'assessments' => $assessmentQuery->orderBy('title')->get(),
        ];
    }

    /** @return array{assessments: Collection, assessmentId: ?int, grades: Collection, summaries: Collection, gradePercentages: Collection} */
    public function reportData(User $user, ?int $assessmentId): array
    {
        $assessmentQuery = Assessment::query();
        if ($user->isTeacher()) {
            $assessmentQuery->where('user_id', $user->id);
        }

        $assessments = $assessmentQuery->orderBy('title')->get();
        if ($assessmentId && ! $assessments->contains('id', $assessmentId)) {
            abort(404);
        }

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
        $summaries = User::where('role', 'student')->orderBy('name')->get()
            ->map(function (User $student) use ($studentGrades): array {
                $summary = $this->calculator->summary($studentGrades->get($student->id, collect()));
                $summary['student'] = $student;

                return $summary;
            });
        $gradePercentages = $grades->mapWithKeys(
            fn (Grade $grade): array => [$grade->id => $this->calculator->percentage($grade)]
        );

        return compact('assessments', 'assessmentId', 'grades', 'summaries', 'gradePercentages');
    }

    /** @param array{assessment_id: int|string, user_id: int|string, score: int|float|string} $data */
    public function create(User $user, array $data): Grade
    {
        $assessment = Assessment::findOrFail($data['assessment_id']);
        if ($user->isTeacher() && (int) $assessment->user_id !== (int) $user->id) {
            abort(403);
        }

        if (! Grade::scoreFitsAssessment($data['score'], $assessment)) {
            throw ValidationException::withMessages([
                'score' => 'The score must be between zero and the assessment maximum.',
            ]);
        }

        if (! $assessment->students()->where('users.id', $data['user_id'])->exists()) {
            throw ValidationException::withMessages([
                'user_id' => 'This student is not assigned to the selected assessment.',
            ]);
        }

        return Grade::create($data);
    }

    public function update(User $user, Grade $grade, int|float|string $score): Grade
    {
        $this->authorizeGrade($user, $grade);
        $assessment = $grade->assessment;

        if (! $assessment || ! Grade::scoreFitsAssessment($score, $assessment)) {
            throw ValidationException::withMessages([
                'score' => 'The score must be between zero and the assessment maximum.',
            ]);
        }

        $grade->update(['score' => $score]);

        return $grade;
    }

    public function delete(User $user, Grade $grade): void
    {
        $this->authorizeGrade($user, $grade);
        $grade->delete();
    }

    private function authorizeGrade(User $user, Grade $grade): void
    {
        abort_unless(
            $user->isAdmin() || ($grade->assessment && (int) $grade->assessment->user_id === (int) $user->id),
            403
        );
    }
}
