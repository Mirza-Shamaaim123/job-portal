<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    //
    public function index(){
        $applications = JobApplication::orderby('created_at','DESC')->with('job','user','employer')->paginate(10);
       // dd($application);
       return view('admin.job-application.list',[
           'applications' => $applications    
           
       ]);
    }
    public function destroy(Request $request){
        $id = $request->id;
        $jobApplication = JobApplication::find($id);
        session()->flash('error', 'Job Application Deleted Successfully');
        if($jobApplication == null){
            return response()->json([
                'status' => false,
                
            ]);
        }
        $jobApplication->delete();
        session()->flash('success', 'Job Application Deleted Successfully');
        return redirect()->route('admin.jobApplications');

    }
}
