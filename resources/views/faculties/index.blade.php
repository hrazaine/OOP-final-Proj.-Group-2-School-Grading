@extends('layouts.master')

@section('Title', 'Faculties Management')

@section('contents')
<div class="grid grid-cols-12 gap-6 mt-6">
    <div class="col-span-12">

        {{-- Add Faculty --}}
        <div class="box">
            <div class="box-header">
                <h2 class="box-title">Add Faculty</h2>
                <p class="text-[.75rem] mb-0 text-textmuted">
                    Create a new academic faculty or department.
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

                <form method="POST" action="{{ route('faculties.store') }}">
                    @csrf

                    <div class="grid grid-cols-12 gap-4 items-end">

                        <div class="col-span-12 md:col-span-4">
                            <label for="name" class="form-label">Faculty Name</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                class="form-control"
                                value="{{ old('name') }}"
                                placeholder="e.g. College of Computing"
                                maxlength="255"
                                required
                            >
                        </div>

                        <div class="col-span-12 md:col-span-2">
                            <label for="code" class="form-label">Code</label>
                            <input
                                id="code"
                                name="code"
                                type="text"
                                class="form-control"
                                value="{{ old('code') }}"
                                placeholder="e.g. CCS"
                                maxlength="50"
                            >
                        </div>

                        <div class="col-span-12 md:col-span-4">
                            <label for="description" class="form-label">Description</label>
                            <input
                                id="description"
                                name="description"
                                type="text"
                                class="form-control"
                                value="{{ old('description') }}"
                                placeholder="Optional short description"
                                maxlength="1000"
                            >
                        </div>

                        <div class="col-span-12 md:col-span-2">
                            <button type="submit" class="ti-btn !text-white !bg-primary w-full">
                                Add Faculty
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Faculties List --}}
        <div class="box">
            <div class="box-header">
                <h2 class="box-title">Faculties List</h2>
            </div>

            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-auto ti-custom-table table-bordered mb-0 text-nowrap w-full !border-defaultborder dark:!border-defaultborder/10">
                        <thead class="bg-light dark:bg-black/20">
                            <tr>
                                <th scope="col">Code</th>
                                <th scope="col">Faculty Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Courses</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($faculties as $faculty)
                                <tr>
                                    <td>{{ $faculty->code ?? '—' }}</td>
                                    <td class="font-medium">{{ $faculty->name }}</td>
                                    <td>{{ $faculty->description ?? '—' }}</td>
                                    <td>{{ $faculty->courses_count }}</td>
                                    <td>
                                        <form
                                            method="POST"
                                            action="{{ route('faculties.destroy', $faculty) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this faculty?')"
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
                                    <td colspan="5" class="text-center text-textmuted">
                                        No faculties recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $faculties->links() }}
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
