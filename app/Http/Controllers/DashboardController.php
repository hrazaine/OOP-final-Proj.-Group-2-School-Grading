<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with live counts from the database.
     */
    public function __invoke(): View
    {
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();
        return view('dashboard', compact('totalStudents', 'totalTeachers'));
    }
}
