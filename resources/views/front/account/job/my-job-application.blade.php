@extends('front.layout.app')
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
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Account Settings</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
               @include('front.account.sidebar')
            </div>
           
            <div class="col-lg-9">
                <div class="card border-0 shadow mb-4">
                   <div class="card border-0 shadow mb-4 p-3">
                    <div class="card-body card-form">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="fs-4 mb-1">Jobs Applied</h3>
                            </div>
                            {{-- <div style="margin-top: -10px;">
                                <a href="{{ route('account.createjob') }}" class="btn btn-primary">Post a Job</a>
                            </div> --}}
                            
                        </div>
                        <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">Title</th>
                                        <th scope="col">Applied Job</th>
                                        <th scope="col">Applicants</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @if($jobApplications->isNotEmpty())
                                    @foreach($jobApplications as $jobApplication)
                                     <tr class="active">
                                        <td>
                                            <div class="job-name fw-500">{{ $jobApplication->job->title }}</div>
                                            <div class="info1">{{ $jobApplication->job->jobType->name }} . {{ $jobApplication->job->location }}</div>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($jobApplication->created_at)->format('d M Y') }}</td>
                                        <td>{{ $jobApplication->job->applications->count()  }} Applications</td>
                                        <td>
                                            @if($jobApplication->job->status == 0)

                                            <div class="job-status text-capitalize">Block</div>

                                            @else

                                            <div class="job-status text-capitalize">Active</div>

                                            @endif
                                            
                                        </td>
                                        <td>
                                            <div class="action-dots float-end">
                                                <button href="#" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a class="dropdown-item" href="{{ route('jobDetail', $jobApplication->job->id) }}"> <i class="fa fa-eye" aria-hidden="true"></i> View</a></li>
                                                    
                                                     <li><a class="dropdown-item" href="#" onclick="removeJob({{ $jobApplication->id }})" ><i class="fa fa-trash" aria-hidden="true"></i> Remove</a></li> 
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="5" class="text-center">No Data Found</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div>
                             {{ $jobApplications->links() }}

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
function removeJob(id){
    if(confirm('Are You sure you want to delete?')){
        $.ajax({
            url : '{{ route("account.removeJobs") }}',
            type : 'post',
            data : {id : id},
            dataType : 'json',
            success : function(response){
                window.location.href = '{{ route("account.myJobApplication") }}'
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



