<?php

namespace App\Http\Controllers;

use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents    = Student::count();
        $activeStudents   = Student::where('status', 'active')->count();
        $inactiveStudents = Student::where('status', 'inactive')->count();
        $trashedStudents  = Student::onlyTrashed()->count();
        $recentStudents   = Student::latest()->take(6)->get();

        return view('dashboard', compact(
            'totalStudents',
            'activeStudents',
            'inactiveStudents',
            'trashedStudents',
            'recentStudents'
        ));
    }
}