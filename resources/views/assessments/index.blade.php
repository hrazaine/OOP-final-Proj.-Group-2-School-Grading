@extends('layouts.master')

@section('Title', $type.' Management')

@section('contents')
<style>
    .assessment-student-picker{max-height:132px;overflow-y:auto;border:1px solid #d9deea;border-radius:5px;background:#fff;padding:6px 9px}
    .assessment-student-option{display:flex;align-items:center;gap:9px;padding:6px 2px;color:#183354;font-size:13px;cursor:pointer}
    .assessment-student-option input{width:16px;height:16px;flex:0 0 auto;accent-color:#0866ed}
    html.dark .assessment-student-picker{background:#111b2a;border-color:#3a4960}
    html.dark .assessment-student-option{color:#d9e2ef}
</style>
<div class="grid grid-cols-12 gap-6 mt-6"><div class="col-span-12">
    <div class="box"><div class="box-header"><h2 class="box-title">Create {{ $type }}</h2><p class="text-sm text-textmuted">Set the assessment name, description, and total points.</p></div>
        <div class="box-body">
            @if (session('success'))<div class="mb-4 rounded border border-green-300 bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-sm text-red-700"><ul class="list-disc ps-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('assessments.store', ['type' => strtolower($type)]) }}">@csrf
                <div class="grid grid-cols-12 gap-4 items-end">
                    <div class="col-span-12 md:col-span-3"><label for="title" class="form-label">{{ $type }} name</label><input id="title" name="title" class="form-control" value="{{ old('title') }}" maxlength="255" required></div>
                    <div class="col-span-12 md:col-span-3"><label for="description" class="form-label">Description</label><textarea id="description" name="description" class="form-control" rows="1" maxlength="5000">{{ old('description') }}</textarea></div>
                    <div class="col-span-12 md:col-span-3">
                        <span class="form-label">Assign to students <span class="font-normal text-textmuted">(select all that apply)</span></span>
                        <div class="assessment-student-picker" role="group" aria-label="Students to assign this assessment to">
                            @foreach ($students as $student)
                                <label class="assessment-student-option" for="create-student-{{ $student->id }}">
                                    <input id="create-student-{{ $student->id }}" type="checkbox" name="student_ids[]" value="{{ $student->id }}" @checked(collect(old('student_ids', []))->contains($student->id))>
                                    <span>{{ $student->name }}</span>
                                </label>
                            @endforeach
                            @if ($students->isEmpty())<span class="text-sm text-textmuted">No students available.</span>@endif
                        </div>
                    </div>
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
                            <fieldset>
                                <legend class="form-label">Assigned students <span class="font-normal text-textmuted">(select all that apply)</span></legend>
                                <div class="assessment-student-picker" role="group" aria-label="Students assigned to {{ $assessment->title }}">
                                    @foreach ($students as $student)
                                        <label class="assessment-student-option" for="edit-student-{{ $assessment->id }}-{{ $student->id }}">
                                            <input id="edit-student-{{ $assessment->id }}-{{ $student->id }}" type="checkbox" name="student_ids[]" value="{{ $student->id }}" @checked($assessment->students->contains('id', $student->id))>
                                            <span>{{ $student->name }}</span>
                                        </label>
                                    @endforeach
                                    @if ($students->isEmpty())<span class="text-sm text-textmuted">No students available.</span>@endif
                                </div>
                            </fieldset>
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
