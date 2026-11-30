<?php

namespace App\Services;

use App\Models\Grade;
use Illuminate\Support\Collection;

class GradeCalculator
{
    public function percentage(Grade $grade): ?float
    {
        $maximumScore = (float) ($grade->assessment?->max_score ?? 0);

        if ($grade->score === null || $maximumScore <= 0) {
            return null;
        }

        return ((float) $grade->score / $maximumScore) * 100;
    }

    /** @param iterable<Grade> $grades */
    public function average(iterable $grades): ?float
    {
        $percentages = collect($grades)
            ->map(fn (Grade $grade): ?float => $this->percentage($grade))
            ->filter(fn (?float $percentage): bool => $percentage !== null);

        return $percentages->isEmpty() ? null : (float) $percentages->avg();
    }

    /** @param iterable<Grade> $grades
     *  @return array{count: int, earned: float, possible: float, average: ?float, status: string}
     */
    public function summary(iterable $grades): array
    {
        $scoredGrades = collect($grades)->filter(fn (Grade $grade): bool => $this->percentage($grade) !== null);
        $average = $this->average($scoredGrades);

        return [
            'count' => $scoredGrades->count(),
            'earned' => (float) $scoredGrades->sum(fn (Grade $grade): float => (float) $grade->score),
            'possible' => (float) $scoredGrades->sum(fn (Grade $grade): float => (float) $grade->assessment->max_score),
            'average' => $average,
            'status' => $average === null ? 'No grades' : ($average >= 75 ? 'Passing' : 'Failing'),
        ];
    }
}
