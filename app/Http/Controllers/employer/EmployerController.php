<?php

namespace App\Http\Controllers\employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class EmployerController extends Controller
{
    //
    public function applicants()
{
    // Employer ki sari jobs fetch karo unke applicants ke sath
    $jobs = \App\Models\Job::with(['applications.user'])
        ->where('user_id', Auth::id()) // sirf current employer ki jobs
        ->paginate(10);
        //dd($jobs);

    return view('employer.applicants', compact('jobs'));
}
}
