<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacultyController extends Controller
{
    /**
     * Display the list of faculties and the creation form.
     */
    public function index(): View
    {
        $faculties = Faculty::withCount('courses')
            ->orderBy('name')
            ->paginate(15);

        return view('faculties.index', compact('faculties'));
    }

    /**
     * Store a newly created faculty.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:faculties,name'],
            'code' => ['nullable', 'string', 'max:50', 'unique:faculties,code'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Faculty::create($validated);

        return redirect()
            ->route('faculties.index')
            ->with('success', 'Faculty added successfully.');
    }

    /**
     * Delete a faculty record.
     */
    public function destroy(Faculty $faculty): RedirectResponse
    {
        $faculty->delete();

        return redirect()
            ->route('faculties.index')
            ->with('success', 'Faculty deleted successfully.');
    }
}
