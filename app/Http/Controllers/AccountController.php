<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobType;
use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use  Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Mail\UserNotificationMail;
use App\Mail\JobApplicationConfirmationMail;
use App\Mail\JobAppliedMail;
use App\Models\SavedJob;
use Illuminate\Support\Facades\Mail;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AccountController extends Controller
{
    //
    public function registration(){
        return view('front.account.registration');
        
    }


public function processRegistration(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'email' => 'required|email|unique:users,email', // ✅ corrected
        'password' => 'required|min:5|same:confirm_password',
        'confirm_password' => 'required|min:5',
        'role'     => 'required|in:user,employer', // sirf user ya employer allowed
    ]);

    if ($validator->passes()) {
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;  // 👈 dropdown se jo select hoga wahi save hoga
        $user->save();

        session()->flash('success', 'User Created Successfully');

        return redirect()->route('account.login');
    } else {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ]);
    }
}



       public function login(){
            return view('front.account.login');
        
    }

    public function authenticate(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if($validator->passes()){
            if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
                $user = Auth::user();
                if($user->role === 'admin'){
                    return redirect()->route('admin.dashboard');
                }
                return redirect()->route('employer.dashboard');

            }else{
                return redirect()->route('account.login')->with(['error' => 'Either email or password is wrong']);

            };

        }else{
            return redirect()->route('account.login')->withErrors($validator)->withInput($request->only('email'));
        };

    }
    public function profile(){
       $id =  Auth::user()->id;
        $user = User::find($id);
        
         
        return view('front.account.profile',[
            "user" => $user
        ]);
        
        
    }
    public function updateProfile(Request $request)
{
    $id = Auth::user()->id;

    $validator = Validator::make($request->all(), [
        'name'  => 'required|min:3',
        'email' => 'required|email|unique:users,email,' . $id,
    ]);

    if ($validator->fails()) {
        return redirect()->back() ->withErrors($validator)->withInput();
    }

    $user = User::find($id);
    $user->name        = $request->name;
    $user->email       = $request->email;
    $user->mobile      = $request->mobile;
    $user->desgination = $request->desgination;
    $user->save();
    return redirect()->route('account.profile') ->with('success', 'User Updated Successfully');
}


    public function logout(){
         Auth::logout();

      
        return redirect()->route('account.login');
        
    }
    public function updateProfilePic(Request $request){
        //dd($request->all());
        $id = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        if($validator->passes()){
            $image = $request->image;
            $ext = $image->getClientOriginalExtension();
            $imageName = $id.'.'.time().'.'.$ext;
            $image->move(public_path('/profile_pic'),$imageName);

            User::where('id', $id)->update([ 'image' => $imageName,]);
            session()->flash('success', 'Profile Picture Updated Successfully');
            return response()->json([
                'status' => true,
                'errors' =>[], 
            ]);
        }else{
           return response()->json([
               'status' => false,
                'errors' => $validator->errors(),
            ]);
        }
    }
    public function createjob(){
      $categories =  Category::orderby('name','ASC')->where('status',1)->get();
      $jobTypes =  JobType::orderby('name','ASC')->where('status',1)->get();



        return view('front.account.job.create',[
            "categories" => $categories,
            "jobTypes" => $jobTypes
            
        ]);
    }
    public function saveJob(Request $request){
        $rules = [
            'title' => 'required|min:5|max:100',
            'category' => 'required',
            'jobType' => 'required',
            'vacancy' => 'required|integer',
            'location' => 'required|max:50',
            'description' => 'required',
            'company_name' => 'required|min:3|max:50',



        ];
        $validator = Validator::make($request->all(),$rules);
        if($validator->passes()){
            $job = new Job();
            $job->title = $request->title;
            $job->category_id = $request->category;
            $job->job_type_id = $request->jobType;
            $job->user_id = Auth::user()->id;
            $job->vacancy = $request->vacancy;
            $job->salary = $request->salary;
            $job->location = $request->location;
            $job->description = $request->description;
            $job->benefits = $request->benefits;
            $job->responsibility = $request->responsibility;
            $job->qualification = $request->qualifications;
            $job->experience = $request->experience;
            $job->keywords = $request->keywords;
            $job->company_name = $request->company_name;
            $job->company_location = $request->location;
            $job->company_website = $request->website;
            $job->save();

            session()->flash('success', 'Job Added Successfully');
            return redirect()->route('account.Jobs');

        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }
    }
    public function Jobs(){
       $jobs = Job::where('user_id', Auth::user()->id)->with('jobType')->orderBy('created_at','DESC')->paginate(10);
       //dd($jobs);


        return view('front.account.job.myjob', [
            "jobs" => $jobs
        ]);
    }
    public function editJob(Request $request, $id){
       // dd($id);
      $categories =  Category::orderby('name','ASC')->where('status',1)->get();
      $jobTypes =  JobType::orderby('name','ASC')->where('status',1)->get();

      $job = Job::where([
          'user_id' => Auth::user()->id,
          'id' => $id
      ])->first();
      //    dd($job);

      if($job == null){
        abort(404);
      }
        return view('front.account.job.edit',[
            "categories" => $categories,
            "jobTypes" => $jobTypes,
            "job" => $job
        ]);
    }

       public function updateJob(Request $request, $id){
        $rules = [
            'title' => 'required|min:5|max:100',
            'category' => 'required',
            'jobType' => 'required',
            'vacancy' => 'required|integer',
            'location' => 'required|max:50',
            'description' => 'required',
            'company_name' => 'required|min:3|max:50',



        ];
        $validator = Validator::make($request->all(),$rules);
        if($validator->passes()){
            $job =  Job::find($id);
            $job->title = $request->title;
            $job->category_id = $request->category;
            $job->job_type_id = $request->jobType;
            $job->user_id = Auth::user()->id;
            $job->vacancy = $request->vacancy;
            $job->salary = $request->salary;
            $job->location = $request->location;
            $job->description = $request->description;
            $job->benefits = $request->benefits;
            $job->responsibility = $request->responsibility;
            $job->qualification = $request->qualifications;
            $job->experience = $request->experience;
            $job->keywords = $request->keywords;
            $job->company_name = $request->company_name;
            $job->company_location = $request->location;
            $job->company_website = $request->website;
            $job->save();

            session()->flash('success', 'Job Updated Successfully');
            return redirect()->route('account.Jobs');

        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }
    }
    public function deleteJob(Request $request){
        $job = Job::where([
            'user_id' => Auth::user()->id,
            'id' => $request->jobId,
        ])->first();

        if($job == null){
            session()->flash('error', 'Job Not Found');
            return response()->json([
                'status' => false,
            ]);
        }
        job::where('id', $request->jobId)->delete();
         session()->flash('success', 'Job Deleted Successfully');
            return response()->json([
                'status' => true,
            ]);
    }
     public function myJobApplication(){
       $jobApplications =  JobApplication::where('user_id', Auth::user()->id)->orderBy('created_at','DESC')->with(['job','job.jobType','job.applications'])->paginate(10);
       
      
         return view('front.account.job.my-job-application',[
             "jobApplications" => $jobApplications
            
     ]);
     }
     public function removeJobs(Request $request){
       $jobApplication =  JobApplication::where(['id'=> $request->id, 'user_id'=> Auth::user()->id])->first();
       if($jobApplication == null){
           session()->flash('error', 'Job Application Not Found');
           return response()->json([
               'status' => false,
           ]);
       }
       JobApplication::find($request->id)->delete();
        session()->flash('error', 'Job Application remove Successfully');
           return response()->json([
               'status' => true,
           ]);

     }
     public function savedJobs(){
      //  $jobApplications =  JobApplication::where('user_id', Auth::user()->id)->with(['job','job.jobType','job.applications'])->paginate(10);
          $savedJobs = SavedJob::where([
                           'user_id' => Auth::user()->id,
                               ])->with(['job','job.jobType','job.applications'])->orderBy('created_at','DESC')->paginate(10); 
      
         return view('front.account.job.saved-jobs',[
            'savedJobs' => $savedJobs
             
            
     ]);
        

     }

  
     public function removeSavedJob(Request $request){
    $savedJob = SavedJob::where([
        'id' => $request->id,
        'user_id' => Auth::user()->id
    ])->first();

    if ($savedJob == null) {
        return response()->json([
            'status' => false,
            'message' => 'Saved job not found'
        ]);
    }

    $savedJob->delete(); // ✅ Correct model

    return response()->json([
        'status' => true,
        'message' => 'Saved job removed successfully'
    ]);
}

public function applyForm($id)
{
    $job = Job::findOrFail($id);
    return view('front.account.cv-upload', compact('job'));
}


public function applyJob(Request $request)
{
    $request->validate([
        'job_id' => 'required|exists:jobs,id',
        'name'   => 'required|string|max:255',
        'email'  => 'required|email',
        'cv'     => 'required|mimes:pdf,doc,docx|max:2048', // CV file check
    ]);

    // CV upload
    $cvName = time() . '_' . $request->file('cv')->getClientOriginalName();
    $request->file('cv')->storeAs('uploads/cv', $cvName, 'public');

    // Save application
    $job = \App\Models\Job::findOrFail($request->job_id);
    $application =    \App\Models\JobApplication::create([
        'job_id'       => $request->job_id,
        'user_id'      => Auth::id(),
        'name'         => $request->name,
        'employer_id' => $job->user_id, // 👈 employer_id yahan se save ho raha hai
        'email'        => $request->email,
        'cv'           => $cvName,
        'applied_date' => now(),
    ]);
    Mail::to($job->user->email)->send(new JobAppliedMail($job, $application));

    Mail::to($application->email)->send(new JobApplicationConfirmationMail($job, $application));

    return redirect()->route('jobs')->with('success', 'Your application has been submitted successfully!');
}






}

