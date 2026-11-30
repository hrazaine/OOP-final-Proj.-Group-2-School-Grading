@extends('layouts.master')

@section('Title', 'My Grades')

@section('contents')
<div class="grid grid-cols-12 gap-6 mt-6"><div class="col-span-12">
    <div class="box"><div class="box-header"><h2 class="box-title">My grade summary</h2><p class="text-sm text-textmuted mb-0">Average uses your graded assessment percentages. Passing begins at 75%.</p></div><div class="box-body">
        @php($scoredGrades = $grades->filter(fn ($grade) => $grade->score !== null && $grade->assessment && (float) $grade->assessment->max_score > 0))
        @php($earned = $scoredGrades->sum('score'))
        @php($possible = $scoredGrades->sum(fn ($grade) => $grade->assessment->max_score))
        <p><strong>Total points:</strong> {{ number_format($earned, 2) }} / {{ number_format($possible, 2) }}</p>
        <p><strong>Final average:</strong> {{ $average === null ? 'No grades yet' : number_format($average, 2).'%' }}</p>
        <p><strong>Status:</strong> {{ $average === null ? 'No grades' : ($average >= 75 ? 'Passing' : 'Failing') }}</p>
    </div></div>
    <div class="box"><div class="box-header"><h2 class="box-title">Assessment results</h2></div><div class="box-body"><div class="table-responsive"><table class="table table-auto ti-custom-table table-bordered mb-0 w-full"><thead><tr><th>Assessment</th><th>Type</th><th>Score</th><th>Percentage</th><th>Result</th></tr></thead><tbody>
        @forelse ($grades as $grade)
            @php($percentage = $grade->score !== null && $grade->assessment?->max_score > 0 ? ($grade->score / $grade->assessment->max_score) * 100 : null)
            <tr><td>{{ $grade->assessment?->title ?? 'Assessment removed' }}</td><td>{{ $grade->assessment?->type ?? '—' }}</td><td>{{ $grade->score ?? 'Not graded' }}{{ $grade->assessment ? ' / '.$grade->assessment->max_score : '' }}</td><td>{{ $percentage === null ? '—' : number_format($percentage, 2).'%' }}</td><td>{{ $percentage === null ? 'Pending' : ($percentage >= 75 ? 'Passing' : 'Failing') }}</td></tr>
        @empty<tr><td colspan="5" class="text-center text-textmuted">No grades recorded yet.</td></tr>@endforelse
    </tbody></table></div></div></div>
</div></div>
@endsection
