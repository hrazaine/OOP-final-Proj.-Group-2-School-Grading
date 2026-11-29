@extends('layouts.master')

@section('Title', 'Grade Reports')

@section('contents')
<div class="grid grid-cols-12 gap-6 mt-6"><div class="col-span-12">
    <div class="box"><div class="box-header"><h2 class="box-title">Student grade summaries</h2><p class="text-sm text-textmuted mb-0">Final grade is the average percentage across recorded assessment scores. Passing starts at 75%.</p></div>
        <div class="box-body"><div class="table-responsive"><table class="table table-auto ti-custom-table table-bordered mb-0 w-full"><thead><tr><th>Student</th><th>Assessments graded</th><th>Total points</th><th>Final average</th><th>Status</th></tr></thead><tbody>
            @forelse ($summaries as $summary)
                <tr><td>{{ $summary['student']->name }}</td><td>{{ $summary['count'] }}</td><td>{{ number_format($summary['earned'], 2) }} / {{ number_format($summary['possible'], 2) }}</td><td>{{ $summary['average'] === null ? '—' : number_format($summary['average'], 2).'%' }}</td><td><span class="{{ $summary['status'] === 'Passing' ? 'text-success' : ($summary['status'] === 'Failing' ? 'text-danger' : 'text-textmuted') }}">{{ $summary['status'] }}</span></td></tr>
            @empty<tr><td colspan="5" class="text-center text-textmuted">No students found.</td></tr>@endforelse
        </tbody></table></div></div>
    </div>
    <div class="box"><div class="box-header"><h2 class="box-title">Assessment results</h2></div><div class="box-body">
        <form method="GET" action="{{ route('grades.reports') }}" class="mb-4 flex flex-wrap gap-3 items-end"><div><label for="assessment_id" class="form-label">Filter by assessment</label><select id="assessment_id" name="assessment_id" class="form-control"><option value="">All assessments</option>@foreach ($assessments as $assessment)<option value="{{ $assessment->id }}" @selected($assessmentId === $assessment->id)>{{ ucfirst($assessment->type) }}: {{ $assessment->title }}</option>@endforeach</select></div><button class="ti-btn ti-btn-primary" type="submit">Show results</button></form>
        <div class="table-responsive"><table class="table table-auto ti-custom-table table-bordered mb-0 w-full"><thead><tr><th>Student</th><th>Assessment</th><th>Score</th><th>Percentage</th><th>Status</th></tr></thead><tbody>
            @forelse ($grades as $grade)
                @php($percentage = $grade->score !== null && $grade->assessment?->max_score > 0 ? ($grade->score / $grade->assessment->max_score) * 100 : null)
                <tr><td>{{ $grade->user?->name ?? 'User deleted' }}</td><td>{{ $grade->assessment?->title ?? 'Assessment deleted' }}</td><td>{{ $grade->score ?? '—' }} / {{ $grade->assessment?->max_score ?? '—' }}</td><td>{{ $percentage === null ? '—' : number_format($percentage, 2).'%' }}</td><td>{{ $percentage === null ? 'Not graded' : ($percentage >= 75 ? 'Passing' : 'Failing') }}</td></tr>
            @empty<tr><td colspan="5" class="text-center text-textmuted">No assessment results match this filter.</td></tr>@endforelse
        </tbody></table></div>
    </div></div>
</div></div>
@endsection
