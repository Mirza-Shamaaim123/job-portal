@extends('front.layout.app')
 @section('content')
    <h2 class="mb-4">Job Applicants</h2>

    @foreach($jobs as $job)
        <div class="card mb-4">
            <div class="card-header">
                <strong>{{ $job->title }}</strong>
            </div>
            <div class="card-body">
                @if($job->applications->count() > 0)
                    <ul>
                        @foreach($job->applications as $application)
                            <li>
                                {{ $application->user->name }} - {{ $application->user->email }}
                                <a href="{{ asset('storage/cv/'.$application->cv) }}" target="_blank">Download CV</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>No applicants yet.</p>
                @endif
            </div>
        </div>
    @endforeach
@endsection 


{{-- @extends('front.layout.app')
@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        @if (session('success'))
  <div class="alert alert-success">
    {{ session('success') }}
  </div>
@endif
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Account Settings</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
               @include('employer.sidebar')
            </div>
           
            <div class="col-lg-9">
                <div class="card border-0 shadow mb-4">
                   <div class="card border-0 shadow mb-4 p-3">
                    <div class="card-body card-form">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="fs-4 mb-1">My Jobs</h3>
                            </div>
                            <div style="margin-top: -10px;">
                                <a href="{{ route('account.createjob') }}" class="btn btn-primary">Post a Job</a>
                            </div>
                            
                        </div>
                        <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">Title</th>
                                        <th scope="col">Job Created</th>
                                        <th scope="col">Applicants</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @if($jobs->isNotEmpty())
                                    @foreach($jobs as $job)
                                     <tr class="active">
                                        <td>
                                            <div class="job-name fw-500">{{ $job->title }}</div>
                                            <div class="info1">{{ $job->jobType->name }} . {{ $job->location }}</div>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($job->created_at)->format('d M Y') }}</td>
                                        <td>{{ $job->applications->count()  }} Applications</td>
                                        <td>
                                            @if($job->status == 1)

                                            <div class="job-status text-capitalize">Active</div>

                                            @else

                                            <div class="job-status text-capitalize">Block</div>

                                            @endif
                                            
                                        </td>
                                        <td>
                                            <div class="action-dots float-end">
                                                <button href="#" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a class="dropdown-item" href="{{ route('jobDetail', $job->id) }}"> <i class="fa fa-eye" aria-hidden="true"></i> View</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('account.editjob', $job->id) }}"><i class="fa fa-edit" aria-hidden="true"></i> Edit</a></li>
                                                    <li><a class="dropdown-item" href="#" onclick="deleteJob({{ $job->id }})" ><i class="fa fa-trash" aria-hidden="true"></i> Delete</a></li>
                                                     <li><a class="dropdown-item" href="{{ route('account.candidates', $job->id) }}') }}" ><i class="fa fa-trash" aria-hidden="true"></i> View Candidates</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div>
                            {{ $jobs->links() }}

                        </div>
                    </div>
                </div> 
                </div>              
            </div>
        </div>
    </div>
</section>
@endsection
@section('customjs')
<script type="text/javascript">
function deleteJob(jobId){
    if(confirm('Are You sure you want to delete?')){
        $.ajax({
            url : '{{ route("account.deleteJob") }}',
            type : 'post',
            data : {jobId : jobId},
            dataType : 'json',
            success : function(response){
                window.location.href = '{{ route("account.Jobs") }}'
     Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: 'Your operation was completed successfully.',
    background: '#1e1e2f',        // dark background
    color: '#ffffff',             // white text
    iconColor: '#4caf50',         // green success icon
    confirmButtonColor: '#4caf50',// green confirm button
    confirmButtonText: 'OK',
    timer: 4000,
    customClass: {
      popup: 'swal2-dark-popup'
    }
  });
            }

        })

    }
}
</script>
<script>
  // Show a simple success message
 // Swal.fire({
 //   icon: 'success',
 //   title: 'Success!',
   // text: 'Job Deleted Successfully.',
    // text: '{{ session('success') }}',
    //showConfirmButton: false,
   // timer: 2000 // auto close after 2 seconds
  //});
</script>
@endsection

 --}}


