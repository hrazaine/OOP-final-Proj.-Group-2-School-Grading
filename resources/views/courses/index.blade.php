@extends('layouts.master')

@section('Title', 'Courses Management')

@section('contents')
<div class="grid grid-cols-12 gap-6 mt-6">
    <div class="col-span-12">

        {{-- Add Course --}}
        <div class="box">
            <div class="box-header">
                <h2 class="box-title">Add Course</h2>
                <p class="text-[.75rem] mb-0 text-textmuted">
                    Create a course and optionally assign a faculty and teacher.
                </p>
            </div>

            <div class="box-body">

                @if (session('success'))
                    <div class="mb-4 rounded border border-green-300 bg-green-50 p-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-sm text-red-700">
                        <ul class="list-disc ps-5 mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('courses.store') }}">
                    @csrf

                    <div class="grid grid-cols-12 gap-4 items-end">

                        <div class="col-span-12 md:col-span-2">
                            <label for="code" class="form-label">Course Code</label>
                            <input
                                id="code"
                                name="code"
                                type="text"
                                class="form-control"
                                value="{{ old('code') }}"
                                placeholder="e.g. CS101"
                                maxlength="50"
                                required
                            >
                        </div>

                        <div class="col-span-12 md:col-span-3">
                            <label for="name" class="form-label">Course Name</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                class="form-control"
                                value="{{ old('name') }}"
                                placeholder="e.g. Intro to Programming"
                                maxlength="255"
                                required
                            >
                        </div>

                        <div class="col-span-12 md:col-span-2">
                            <label for="faculty_id" class="form-label">Faculty</label>
                            <select id="faculty_id" name="faculty_id" class="form-control">
                                <option value="">None</option>
                                @foreach ($faculties as $faculty)
                                    <option value="{{ $faculty->id }}" @selected(old('faculty_id') == $faculty->id)>
                                        {{ $faculty->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-12 md:col-span-2">
                            <label for="teacher_id" class="form-label">Teacher</label>
                            <select id="teacher_id" name="teacher_id" class="form-control">
                                <option value="">Unassigned</option>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" @selected(old('teacher_id') == $teacher->id)>
                                        {{ $teacher->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-6 md:col-span-1">
                            <label for="units" class="form-label">Units</label>
                            <input
                                id="units"
                                name="units"
                                type="number"
                                class="form-control"
                                value="{{ old('units', 3) }}"
                                min="1"
                                max="20"
                                required
                            >
                        </div>

                        <div class="col-span-6 md:col-span-2">
                            <button type="submit" class="ti-btn !text-white !bg-primary w-full">
                                Add Course
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Courses List --}}
        <div class="box">
            <div class="box-header">
                <h2 class="box-title">Courses List</h2>
            </div>

            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-auto ti-custom-table table-bordered mb-0 text-nowrap w-full !border-defaultborder dark:!border-defaultborder/10">
                        <thead class="bg-light dark:bg-black/20">
                            <tr>
                                <th scope="col">Code</th>
                                <th scope="col">Course Name</th>
                                <th scope="col">Faculty</th>
                                <th scope="col">Teacher</th>
                                <th scope="col">Units</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($courses as $course)
                                <tr>
                                    <td>{{ $course->code }}</td>
                                    <td class="font-medium">{{ $course->name }}</td>
                                    <td>{{ $course->faculty?->name ?? '—' }}</td>
                                    <td>{{ $course->teacher?->name ?? 'Unassigned' }}</td>
                                    <td>{{ $course->units }}</td>
                                    <td>
                                        <form
                                            method="POST"
                                            action="{{ route('courses.destroy', $course) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this course?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ti-btn ti-btn-sm ti-btn-danger !border-danger/20">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-textmuted">
                                        No courses recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $courses->links() }}
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
