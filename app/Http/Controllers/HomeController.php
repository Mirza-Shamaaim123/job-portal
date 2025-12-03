<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Job;
use Illuminate\Support\Facades\Auth;  // یہ ضروری ہے
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // This method will show our home page
    // public function index(){
    //     if(Auth::check()){
    //     $user = Auth::user();
    //     if($user->role === 'admin'){
    //         return redirect()->route('admin.dashboard');
    //     }
    //     // باقی logic
    // }
        

    //     $categories = Category::where('status',1)->orderBy('name','ASC')->take(8)->get();
    //     $newcategories = Category::where('status',1)->orderBy('name','ASC')->get();
        
    //     $featuredJobs = Job::where('status',1)
    //                        ->orderBy('created_at','DESC')
    //                        ->where('isFeatured',1)
    //                        ->with('jobType')
    //                        ->take(6)
    //                        ->get();
    //     $leatestJobs = Job::where('status',1)->with('jobType')->orderBy('created_at','DESC')->take(6)->get();
    //     return view('front.home',[
    //         "categories" => $categories,
    //         "featuredJobs" => $featuredJobs,
    //         "leatestJobs" => $leatestJobs,
    //         "newcategories" => $newcategories
    //     ]);
        
    // }

    public function index()
{
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
    }

    // Categories with job count
    $categories = Category::withCount(['jobs' => function ($query) {
            $query->where('status', 1); // sirf active jobs count karna
        }])
        ->where('status', 1)
        ->orderBy('name', 'ASC')
        ->take(8)
        ->get();

    $newcategories = Category::withCount(['jobs' => function ($query) {
            $query->where('status', 1);
        }])
        ->where('status', 1)
        ->orderBy('name', 'ASC')
        ->get();

    $featuredJobs = Job::where('status', 1)
        ->orderBy('created_at', 'DESC')
        ->where('isFeatured', 1)
        ->with('jobType')
        ->take(6)
        ->get();

    $leatestJobs = Job::where('status', 1)
        ->with('jobType')
        ->orderBy('created_at', 'DESC')
        ->take(6)
        ->get();

    return view('front.home', [
        "categories" => $categories,
        "featuredJobs" => $featuredJobs,
        "leatestJobs" => $leatestJobs,
        "newcategories" => $newcategories
    ]);
}














public function search(Request $request){
    
}
  
}
