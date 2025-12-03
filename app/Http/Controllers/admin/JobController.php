<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobType;
use Illuminate\Http\Request;
use  Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    //
    public function index(){
        $jobs = Job::orderBy('created_at','desc')->with('user')->paginate(10);
        //dd($jobs);
        return view('admin.jobs.list',[
            'jobs' => $jobs
        ]);
    }
    public function edit($id){
        $job = Job::findOrFail($id);
        $categories =   Category::orderby('name','asc')->get();
        $jobTypes = JobType::orderby('name','asc')->get();

        return view('admin.jobs.edit',[
            'job' => $job,
            'categories' => $categories,
            'jobTypes' => $jobTypes

        ]);
    }

     public function updateJob(Request $request, $id)
{
    $rules = [
        'title' => 'required|min:5|max:100',
        'category' => 'required',
        'jobType' => 'required',
        'vacancy' => 'required|integer',
        'location' => 'required|max:50',
        'description' => 'required',
        'company_name' => 'required|min:3|max:50',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->passes()) {
        $job = Job::findOrFail($id);

        $job->title            = $request->title;
        $job->category_id      = $request->category;
        $job->job_type_id      = $request->jobType;
        $job->vacancy          = $request->vacancy;
        $job->salary           = $request->salary;
        $job->location         = $request->location;
        $job->description      = $request->description;
        $job->benefits         = $request->benefits;
        $job->responsibility   = $request->responsibility;
        $job->qualification    = $request->qualifications;
        $job->experience       = $request->experience;
        $job->keywords         = $request->keywords;
        $job->company_name     = $request->company_name;
        $job->company_location = $request->location;
        $job->company_website  = $request->website;
        $job->status           = $request->status;
        $job->isFeatured       = $request->has('isFeatured') ? 1 : 0;

        $job->save();

        session()->flash('success', 'Job Updated Successfully');
        return redirect()->route('admin.jobs');
    } else {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ]);
    }
}














    public function destory($id) {
    $job = Job::find($id);
    

    if ($job == null) {
        session()->flash('error', 'job Not Found');
        return response()->json(['status' => false]);
    } else {
        $job->delete();
        session()->flash('success', 'job Deleted Successfully');
        return redirect()->route('admin.jobs');
    }
}
}
