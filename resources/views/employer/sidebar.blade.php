               <div class="card border-0 shadow mb-4 p-3">
              <div class="s-body text-center mt-3">
              @if (Auth::user()->image)
             <img src="{{ asset('profile_pic/' . Auth::user()->image) }}" alt="avatar" class=" h-[150px] w-[150px] "
                 style="width: 150px;">
         @else
             <img src="{{ asset('assets/images/avatar7.png') }}" alt="avatar" class="rounded-circle img-fluid"
                 style="width: 150px;">
         @endif
         </div>
          <div class="d-flex justify-content-center mt-2 mb-2">
             <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button" class="btn btn-primary">Change
                 Profile Picture</button>
         </div>
                
                
                <div class="card account-nav border-0 shadow mb-4 mb-lg-0">
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush ">
                            <li class="list-group-item d-flex justify-content-between p-3">
                                <a href="{{ route('account.profile') }}">Account Settings</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between p-3">
                                <a href="{{ route('account.myJobs') }}">Post a Job</a>
                            </li>
                             <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                 <a href="{{ route('account.Jobs') }}">My Jobs</a>
             </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                                <a href="{{ route('admin.employers') }}"> Employers</a>
                            </li>
                            {{-- <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                                <a href="{{ route('employer.applicants') }}"> Applied Jobs</a>
                            </li> --}}
                             <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                                <a href="{{ route('account.logout') }}">Log Out</a>
                            </li>                                                     
                        </ul>
                    </div>
                </div>
                </div>