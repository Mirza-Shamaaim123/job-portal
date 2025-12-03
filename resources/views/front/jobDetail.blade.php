@extends('front.layout.app')
@section('main')
<section class="section-4 bg-2">    
    <div class="container pt-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('jobs') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> &nbsp;Back to Jobs</a></li>
                    </ol>
                </nav>
            </div>
        </div> 
    </div>
    <div class="container job_details_area">
        <div class="row pb-5">
            <div class="col-md-8">
               
                <div class="card shadow border-0">
                    <div class="job_details_header">
                        <div class="single_jobs white-bg d-flex justify-content-between">
                            <div class="jobs_left d-flex align-items-center">
                                
                                <div class="jobs_conetent">
                                    <a href="#">
                                        <h4>{{ $job->title }}</h4>
                                    </a>
                                    <div class="links_locat d-flex align-items-center">
                                        <div class="location">
                                            <p> <i class="fa fa-map-marker"></i> {{ $job->location }}</p>
                                        </div>
                                        <div class="location">
                                            <p> <i class="fa fa-clock-o"></i> {{ $job->jobType->name }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="jobs_right">
                                <div class="apply_now">
                                    <a class="heart_mark"  data-id="{{ $job->id }}"    href="javascript:void(0)" onclick="saveJob({{ $job->id }})"> 
                                         @if(Auth::check() && Auth::user()->savedJobs->contains($job->id))
                                             <i class="fa fa-heart text-success"></i>
                                              @else
                                             <i class="fa fa-heart-o"></i>
                                              @endif
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="descript_wrap white-bg">
                        <div class="single_wrap">
                            <h4>Job description</h4>
                            <p>{!! nl2br($job->description)  !!}</p>
                        </div>
                        <div class="single_wrap">
                            <h4>Responsibility</h4>
                            @if(!empty($job->responsibility))
                            <p>{!! nl2br($job->responsibility)  !!}</p>
                            @endif
                            
                        </div>
                        <div class="single_wrap">
                            <h4>Qualifications</h4>
                            @if(!empty($job->qualification))
                           <p>{!! nl2br($job->qualification)  !!}</p>
                           @endif
                        </div>
                        <div class="single_wrap">
                            <h4>Benefits</h4>
                            @if(!empty($job->benefits))
                            <p>{!! nl2br($job->benefits)  !!}</p>
                            @endif
                        </div>
                        <div class="border-bottom"></div>
                        {{-- <div class="pt-3 text-end">
                             @if(Auth::check())
                             <a href="#" onclick = "saveJob({{ $job->id }})" class="btn btn-secondary">Save</a>
                            @else
                            <a href="{{ route('account.login') }}" class="btn btn-primary disabled:">Login to Save</a>
                            @endif
                           
                            @if(Auth::check())
                            <a href="#" onclick = "applyJob({{ $job->id }})" class="btn btn-primary">Apply</a>
                            @else
                            <a href="{{ route('account.login') }}" class="btn btn-primary disabled:">Login to Apply</a>
                            @endif
                            @if(Auth::check()->role == 'employer')
                            <a href="#"  class="btn btn-primary">Employer cant apply</a>
                            @endif
                            
                        </div> --}}
                        <div class="pt-3 text-end">
    @if(Auth::check())
        {{-- Agar employer hai --}}
        @if(Auth::user()->role == 'employer')
            <a href="#" class="btn btn-danger">Employer can't apply</a>
        @else
            <a href="#" onclick="applyJob({{ $job->id }})" class="btn btn-primary">Apply</a>
        @endif

        {{-- <a href="#" onclick="saveJob({{ $job->id }})" class="btn btn-secondary">Save</a> --}}
    @else
        <a href="{{ route('account.login') }}" class="btn btn-primary">Login to Apply</a>
        <a href="{{ route('account.login') }}" class="btn btn-secondary">Login to Save</a>
    @endif
</div>

                    </div>
                </div>
              
              









            </div>
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Job Summery</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Published on: <span>{{ \Carbon\Carbon::parse($job->created_at)->format('d M, Y') }}</span></li>
                                <li>Vacancy: <span>{{ $job->vacancy }}</span></li>
                                <li>Salary: <span>{{ $job->salary }}</span></li>
                                <li>Location: <span>{{ $job->location }}</span></li>
                                <li>Job Nature: <span> {{ $job->jobType->name }}</span></li>
                                <li>Employer: <span>{{ $job->employer->name ?? 'N/A' }}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card shadow border-0 my-4">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Company Details</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Name: <span>{{ $job->company_name }}</span></li>
                                <li>Locaion: <span>{{ $job->company_location }}</span></li>
                                <li>Webite: <span><a href="{{ $job->company_website }}">{{ $job->company_website }}</a></span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                @if(Auth::user())
                @if(Auth::user()->id == $job->user_id)
              <div class="card shadow border-0 mt-4 ">
                    <div class="job_details_header">
                        <div class="single_jobs white-bg d-flex justify-content-between">
                            <div class="jobs_left d-flex align-items-center">
                                
                                <div class="jobs_conetent">
                                
                                        <h4>Applicants</h4>
                                    
                                </div>
                            </div>
                            <div class="jobs_right"></div>
                        </div>
                    </div>
                    <div class="descript_wrap white-bg">
                        <table class="table table-striped">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Applied Date</th>
                            </tr>
                            @if($applications->isnotEmpty())
                            @foreach($applications as $application)
                            <tr>
                                <td>{{ $application->user->name }}</td>
                                <td>{{ $application->user->email }}</td>
                                <td>{{ $application->user->mobile }}</td>
                                <td>{{ \Carbon\Carbon::parse($application->applied_date)->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                            @endif
                        </table>

                       </div>
                    </div>
                </div>

        </div>
        @endif
         @endif
        </div>
    </div>
</section>

@endsection
@section('customjs')
<script type="text/javascript">


function applyJob(id){
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to apply for this job?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#4caf50',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Apply',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            let url = "{{ route('job.applyForm', ':id') }}";
            url = url.replace(':id', id);
            window.location.href = url; // ✅ redirect to form page
        }
    })
}

function saveJob(id){
    
     $.ajax({
         url : '{{ route("saveJob") }}',
         type : 'POST',
         data : {
             id: id,
             _token: '{{ csrf_token() }}'
         },
         dataType : 'json',
         success : function(response){
             if(response.status){
                 Swal.fire({
                     icon: 'success',
                     title: 'Success!',
                     text: response.message,
                     timer: 1500,
                     showConfirmButton: false
                 });

                 // 🔴 icon ko color change karo / class toggle karo
                 let heartIcon = $("a.heart_mark[data-id='" + id + "'] i");

                 if (heartIcon.hasClass("fa-heart-o")) {
                     heartIcon.removeClass("fa-heart-o").addClass("fa-heart text-success");
                 } else {
                     heartIcon.removeClass("fa-heart text-danger").addClass("fa-heart-o");
                 }

             } else {
                 Swal.fire({
                     icon: 'error',
                     title: 'Oops!',
                     text: response.message,
                 });
             }
         },
         error: function(){
             Swal.fire({
                 icon: 'error',
                 title: 'Error!',
                 text: 'Something went wrong, please try again.'
             });
        }
   });
}






























//  function saveJob(id){
//      $.ajax({
//          url : '{{ route("saveJob") }}',
//          type : 'POST',
//          data : {
//              id: id,
//              _token: '{{ csrf_token() }}' // CSRF token zaroor bhejo
//          },
//          dataType : 'json',
//          success : function(response){
//              if(response.status){
//                  Swal.fire({
//                      icon: 'success',
//                      title: 'Success!',
//                      text: response.message,
//                      timer: 2000,
//                      showConfirmButton: false
//                  }).then(() => {
//                      // Agar reload karna hai to yahan reload karwa lo
//                      window.location.reload();
//                  });
//              } else {
//                     Swal.fire({
//                      icon: 'error',
//                      title: 'Oops!',
//                      text: response.message,
//                  });
//              }
//          },
//          error: function(){
//              Swal.fire({
//                  icon: 'error',
//                  title: 'Error!',
//                  text: 'Something went wrong, please try again.'
//              });
//         }
//    });
//  }















</script>


@endsection


