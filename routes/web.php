<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\JobApplicationController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\JobController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\employer\EmployerController;

//Route::get('/', function () {
 //   return view('welcome');
//});
        // Home page show karega
Route::get('/', [HomeController::class, 'index'])->name('home')->middleware(['redirect_employer']);



        // All jobs list show karega
Route::get('/jobs', [JobsController::class, 'index'])->name('jobs');
        // Specific job detail show karega

Route::get('/jobs/detail/{id}', [JobsController::class, 'detail'])->name('jobDetail');
        
        // Job apply karne ka form submit hoga
Route::post('/apply-job', [JobsController::class, 'applyJob'])->name('applyJob');
        
Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile')->middleware(['user_check']); 
        // Job ko save (favorite) karne ke liye
Route::post('/save-job', [JobsController::class, 'saveJob'])->name('saveJob');
        // User ka profile page show karega (sirf logged-in user dekh sakta hai)
Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile')->middleware(['user_check']);
        // User ko logout karega
Route::get('/account/logout', [AccountController::class, 'logout'])->name('account.logout');
        // Registration page show karega
Route::get('/account/register', [AccountController::class, 'registration'])->name('account.registration')->middleware('profile_check');
        // Registration form process karega (new user banega)
Route::post('/account/process-register', [AccountController::class, 'processRegistration'])->name('account.processRegistration');
        // Login page show karega
Route::get('/account/login', [AccountController::class, 'login'])->name('account.login')->middleware('profile_check');
        // Login form authenticate karega (email/password check)
Route::post('/account/authenticate', [AccountController::class, 'authenticate'])->name('account.authenticate');
        // Profile update karne ke liye
Route::put('/account/profile-update', [AccountController::class, 'updateProfile'])->name('account.updateProfile');
        // Profile picture update karne ke liye
Route::get('/account/update-profile-pic', [AccountController::class, 'updateProfilePic'])->name('account.updateProfilePic');
Route::post('/account/update-profile-pic', [AccountController::class, 'updateProfilePic'])->name('account.updateProfilePic');
        // New job create karne ka page show karega
Route::get('/account/create-job', [AccountController::class, 'createjob'])->name('account.createjob');
        // Job create karne ka form submit hoga (my jobs me add karega)
Route::post('/account/create-job', [AccountController::class, 'myJobs'])->name('account.myJobs');
            // Job save karne ke liye (account side)
Route::post('/account/save-job', [AccountController::class, 'saveJob'])->name('account.saveJob');
            // User ki apni jobs list show karega
Route::get('/account/my-job', [AccountController::class, 'Jobs'])->name('account.Jobs');
            // User ki job edit karne ka page show karega
Route::get('account/my-job/edit/{jobId}', [AccountController::class, 'editJob'])->name('account.editjob');
            // Job edit form submit karke update karega
Route::post('/account/update-job/{jobId}', [AccountController::class, 'updateJob'])->name('account.updateJob');
            // User ki job delete karne ka page show karega
Route::post('/account/delete-job', [AccountController::class, 'deleteJob'])->name('account.deleteJob');
            // User ki job applications show karega
Route::get('/account/my-job-application', [AccountController::class, 'myJobApplication'])->name('account.myJobApplication')->middleware(['user_check']);
            // Job application remove karne ke liye
Route::post('/account/remove-job-application', [AccountController::class, 'removeJobs'])->name('account.removeJobs');
            // Saved jobs list show karega
Route::get('/account/saved-job', [AccountController::class, 'savedJobs'])->name('account.savedJobs')->middleware(['user_check']);
            // Saved job remove karne ke liye
Route::post('/account/remove-saved-job', [AccountController::class, 'removeSavedJob'])->name('account.removeSavedJob');
//
Route::get('/job/apply/{id}', [AccountController::class, 'applyForm'])->name('job.applyForm');
Route::post('/job/apply', [AccountController::class, 'applyJob'])->name('applyJob');

// Employer job applicants dekhne ke liye
Route::get('/account/job/{jobId}', [JobsController::class, 'candidates'])
    ->name('account.candidates');


//                          ADMIN ROUTTES
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard')->middleware(['admin_check']);

Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users')->middleware(['admin_check']);

Route::get('/admin/users/{id}', [UserController::class, 'edit'])->name('admin.users.edit')->middleware(['admin_check']);

Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update')->middleware(['admin_check']);

Route::delete('/admin/users/{id}', [UserController::class, 'destory'])->name('admin.users.destory')->middleware('admin_check');

Route::get('/admin/jobs', [JobController::class, 'index'])->name('admin.jobs')->middleware(['admin_check']);

Route::get('/admin/jobs/edit/{id}', [JobController::class, 'edit'])->name('admin.jobs.edit')->middleware(['admin_check']);

Route::delete('/admin/jobs/{id}', [JobController::class, 'destory'])->name('admin.jobs.destory')->middleware('admin_check');

Route::put('/admin/jobs/{id}', [JobController::class, 'updateJob'])->name('admin.jobs.updateJob')->middleware(['admin_check']);

Route::get('/admin/job-applications', [JobApplicationController::class, 'index'])->name('admin.jobApplications')->middleware(['admin_check']);

Route::delete('/admin/job-applications/{id}', [JobApplicationController::class, 'destroy'])->name('admin.jobApplications.destroy')->middleware('admin_check');

Route::get('/admin/employers', [UserController::class, 'employers'])->name('admin.employers')->middleware('auth');
//                      EMPLOYER ROUTTES
Route::get('/employer/dashboard', [DashboardController::class, 'second'])->name('employer.dashboard')->middleware(['employer_check']);

Route::get('/admin/employers', [UserController::class, 'employers'])->name('admin.employers')->middleware('auth');



