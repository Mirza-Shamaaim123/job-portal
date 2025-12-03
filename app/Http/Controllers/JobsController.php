<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\JobType;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\UserNotificationMail;
use App\Models\SavedJob;
use Illuminate\Http\Request;


class JobsController extends Controller
{
    //
    
    public function index(Request $request){
        $categories = Category::where('status',1)->get();
        $jobTypes = JobType::where('status',1)->get();
       $jobs = Job::where('status',1);
       // Search Using Keyword
       if(!empty($request->keyword)){
          $jobs = $jobs->where(function($query) use ($request){
              $query->orWhere('title','like','%'.$request->keyword.'%');
              $query->orWhere('keywords','like','%'.$request->keyword.'%');
          });
       }
//        Search Using location
if(!empty($request->location)){
    $jobs = $jobs->where('location',$request->location);
}
// Search Using Category
// if(!empty($request->category)){
//     $jobs = $jobs->where('category_id',$request->category);
// }

if (!empty($request->category)) {
    $category = Category::where('name', $request->category)->first();
    if ($category) {
        $jobs = $jobs->where('category_id', $category->id);
    }
}


// Search Using JobType
if(!empty($request->jobType)){
    $jobTypesArray = explode(",",$request->jobType);
    $jobs = $jobs->whereIn('job_type_id',$jobTypesArray);
}
// Serch Using  experience
if(!empty($request->experience)){
    $jobs = $jobs->where('experience',$request->experience);
}
$short = $request->short; // "1" ya "0" string me aayega

if($short == '1'){
    $jobs = $jobs->orderBy('created_at','DESC');
}elseif($short == '0'){
     $jobs = $jobs->orderBy('created_at','ASC');
}else{
    $jobs = $jobs->orderBy('created_at','DESC');
}

// dd($short);

       $jobs = $jobs->orderBy('created_at','DESC')->with('jobType')->paginate(9);
        return view('front.jobs',[
            "categories" => $categories,
            "jobTypes" => $jobTypes,
            "jobs" => $jobs
        ]);
    }
    // This method will show job detail page
    public function detail($id){
        $job = Job::where([
            "id" => $id,
            "status" => 1
        ])->with('jobType','category')->first();
        //dd($job);
        if($job == null){
            abort(404);

        }

// fetch apply user for job on detail page
       $applications = JobApplication::where('job_id',$id)->with('user')->get();
      // dd($applications);
      $job = Job::with(['jobType', 'employer'])->findOrFail($id);



      










        return view('front.jobDetail',[
            "job" => $job,
            "applications" => $applications
        ]);
    }
    public function applyJob(Request $request){
         $id = $request->id;
    $job = Job::find($id);

    // 1. Job exist check
    if (!$job) {
        session()->flash('error', 'Job Not Found');
        return response()->json([
            'status' => false,
            'message' => 'Job Not Found'
        ]);
    }

    // 2. Agar user employer hai (kisi bhi job pe apply nahi kar sakta)
    if (Auth::user()->role === 'employer') {
        session()->flash('error', 'Employers cannot apply for jobs');
        return response()->json([
            'status' => false,
            'message' => 'Employers cannot apply for jobs'
        ]);
        
    }

    // 3. Agar user apni job par apply kar raha hai (double protection)
    if ($job->user_id == Auth::id()) {
        session()->flash('error', 'You cannot apply for your own job');
        return response()->json([
            'status' => false,
            'message' => 'You cannot apply for your own job'
        ]);
    }

    // 4. Duplicate application check
    $alreadyApplied = JobApplication::where('job_id', $job->id)
        ->where('user_id', Auth::id())
        ->exists();

    if ($alreadyApplied) {
        session()->flash('error', 'You have already applied for this job');
        return response()->json([
            'status' => false,
            'message' => 'You have already applied for this job'
        ]);
    }

    // 5. Application save
    $application = new JobApplication();
    $application->job_id = $job->id;
    $application->user_id = Auth::id();
    $application->employer_id = $job->user_id; // job ka employer
    $application->applied_date = now();
    $application->save();

    // 6. Employer ko email bhejna
    $employer = User::find($job->user_id);
    if ($employer) {
        $mailData = [
            'employer' => $employer,
            'user' => Auth::user(),
            'job' => $job,
        ];
        Mail::to($employer->email)->send(new UserNotificationMail($mailData));
    }

    // 7. Success response
    session()->flash('success', 'Job Applied Successfully');
    return response()->json([
        'status' => true,
        'message' => 'Job Applied Successfully'
    ]);

}
public function saveJob(Request $request){
        $id = $request->id;
        $job = Job::find($id);
        if($job == null){
            session()->flash('error','Job Not Found');
            return response()->json([
                'status' => false,
                'message' => 'Job Not Found'
                
            ]);
        }
        // Check if job is already saved
       $count =  SavedJob::where([
           'user_id' => Auth::user()->id,
           'job_id' => $id
        ])->count();
        if($count > 0){
            session()->flash('error','Job Already Saved');
            return response()->json([
                'status' => false,
                'message' => 'Job Already Saved'
                
            ]);
        }
        $savedJob = new SavedJob();
        $savedJob->user_id = Auth::user()->id;
        $savedJob->job_id = $id;
        $savedJob->save();
        
        // $job->is_saved = 1;
        // $job->save();
         session()->flash('success','Job Saved Successfully');
         return response()->json([
             'status' => true,
             'message' => 'Job Saved Successfully'
            
         ]);
}


public function candidates($jobId)
{
    $job = Job::with('applications.user') // job کے ساتھ applicants اور ان کے user data
        ->where('id', $jobId)
        ->where('user_id', Auth::id()) // sirf apni job dekh سکے
        ->firstOrFail();

    return view('front.account.job.candidates', compact('job'));
}















}
