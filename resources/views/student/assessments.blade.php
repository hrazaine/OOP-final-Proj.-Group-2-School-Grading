@extends('layouts.master')

@section('Title', 'My Assessments')

@section('contents')
<div class="box mt-6"><div class="box-header"><h2 class="box-title">My assigned assessments</h2></div><div class="box-body"><div class="table-responsive"><table class="table table-auto ti-custom-table table-bordered mb-0 w-full"><thead><tr><th>Assessment</th><th>Type</th><th>Description</th><th>Total points</th><th>Date</th><th>My result</th></tr></thead><tbody>
@forelse ($assessments as $assessment)
    @php($grade = $assessment->grades->first())
    <tr><td>{{ $assessment->title }}</td><td>{{ $assessment->type }}</td><td>{{ $assessment->description ?: '—' }}</td><td>{{ $assessment->max_score }}</td><td>{{ $assessment->assessment_date?->format('M j, Y') ?? '—' }}</td><td>{{ $grade?->score === null ? 'Not graded' : $grade->score.' / '.$assessment->max_score }}</td></tr>
@empty<tr><td colspan="6" class="text-center text-textmuted">No assessments have been assigned to you.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection
