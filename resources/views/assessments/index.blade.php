@extends('layouts.master')

@section('Title', $type.' Management')

@section('contents')
<div class="grid grid-cols-12 gap-6 mt-6"><div class="col-span-12">
    <div class="box"><div class="box-header"><h2 class="box-title">Create {{ $type }}</h2><p class="text-sm text-textmuted">Set the assessment name, description, and total points.</p></div>
        <div class="box-body">
            @if (session('success'))<div class="mb-4 rounded border border-green-300 bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-sm text-red-700"><ul class="list-disc ps-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('assessments.store', ['type' => strtolower($type)]) }}">@csrf
                <div class="grid grid-cols-12 gap-4 items-end">
                    <div class="col-span-12 md:col-span-3"><label for="title" class="form-label">{{ $type }} name</label><input id="title" name="title" class="form-control" value="{{ old('title') }}" maxlength="255" required></div>
                    <div class="col-span-12 md:col-span-3"><label for="description" class="form-label">Description</label><textarea id="description" name="description" class="form-control" rows="1" maxlength="5000">{{ old('description') }}</textarea></div>
                    <div class="col-span-12 md:col-span-3"><label for="student_ids" class="form-label">Assign to students</label><select id="student_ids" name="student_ids[]" class="form-control" multiple size="2">@foreach ($students as $student)<option value="{{ $student->id }}" @selected(collect(old('student_ids', []))->contains($student->id))>{{ $student->name }}</option>@endforeach</select></div>
                    <div class="col-span-6 md:col-span-1"><label for="max_score" class="form-label">Points</label><input id="max_score" name="max_score" type="number" class="form-control" value="{{ old('max_score', 100) }}" min="0.01" step="0.01" required></div>
                    <div class="col-span-6 md:col-span-1"><label for="assessment_date" class="form-label">Date</label><input id="assessment_date" name="assessment_date" type="date" class="form-control" value="{{ old('assessment_date') }}"></div>
                    <div class="col-span-12 md:col-span-1"><button type="submit" class="ti-btn !text-white !bg-primary w-full">Add</button></div>
                </div>
                @if ($students->isEmpty())<p class="mt-3 text-sm text-danger">There are no student accounts to assign this assessment to.</p>@endif
            </form>
        </div>
    </div>
    <div class="box"><div class="box-header"><h2 class="box-title">{{ $type }} Records</h2></div><div class="box-body"><div class="table-responsive">
        <table class="table table-auto ti-custom-table table-bordered mb-0 text-nowrap w-full"><thead><tr><th>Created by</th><th>{{ $type }}</th><th>Assigned students</th><th>Total points</th><th>Date</th><th>Actions</th></tr></thead><tbody>
            @forelse ($assessments as $assessment)
                <tr><td>{{ $assessment->user?->name ?? 'User deleted' }}</td><td>{{ $assessment->title }}@if($assessment->description)<div class="text-xs text-textmuted">{{ $assessment->description }}</div>@endif</td><td>{{ $assessment->students->pluck('name')->join(', ') ?: 'No students assigned' }}</td><td>{{ $assessment->max_score }}</td><td>{{ $assessment->assessment_date?->format('M j, Y') ?? '—' }}</td><td>
                    <details class="mb-2"><summary class="ti-btn ti-btn-sm ti-btn-light">Edit</summary>
                        <form method="POST" action="{{ route('assessments.update', $assessment) }}" class="mt-2 grid gap-2 min-w-64">@csrf @method('PUT')
                            <input name="title" class="form-control" value="{{ $assessment->title }}" required maxlength="255" aria-label="Assessment name">
                            <textarea name="description" class="form-control" rows="2" maxlength="5000" aria-label="Description">{{ $assessment->description }}</textarea>
                            <input name="max_score" type="number" class="form-control" min="0.01" step="0.01" value="{{ $assessment->max_score }}" required aria-label="Maximum points">
                            <label class="form-label">Assigned students</label>
                            <select name="student_ids[]" class="form-control" multiple size="4">@foreach ($students as $student)<option value="{{ $student->id }}" @selected($assessment->students->contains('id', $student->id))>{{ $student->name }}</option>@endforeach</select>
                            <input name="assessment_date" type="date" class="form-control" value="{{ $assessment->assessment_date?->format('Y-m-d') }}" aria-label="Date">
                            <button class="ti-btn ti-btn-sm ti-btn-primary" type="submit">Save changes</button>
                        </form>
                    </details>
                    <form method="POST" action="{{ route('assessments.destroy', $assessment) }}" onsubmit="return confirm('Delete this {{ strtolower($type) }}?')">@csrf @method('DELETE')<button type="submit" class="ti-btn ti-btn-sm ti-btn-danger">Delete</button></form>
                </td></tr>
            @empty<tr><td colspan="6" class="text-center text-textmuted">No {{ strtolower($type) }} records yet.</td></tr>@endforelse
        </tbody></table>
    </div></div></div>
</div></div>
@endsection
