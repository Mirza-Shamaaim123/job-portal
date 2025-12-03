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
                @if(Auth::check() && Auth::user()->role === 'admin')
                @include('admin.sidebar')
                @elseif(Auth::check() && Auth::user()->role === 'user')
                @include('user.sidebar')
                @else
                @include('employer.sidebar')
                @endif
               
            </div>
           
            <div class="col-lg-9">
                <div class="card border-0 shadow mb-4">
                    <form action="{{ route('account.updateProfile') }}" method="post" name="userForm" id="userForm">
                         @csrf
                         @method('PUT') 
                   
                    <div class="card-body  p-4">
                        <h3 class="fs-4 mb-1">My Profile</h3>
                        <div class="mb-4">
                            <label for="" class="mb-2">Name*</label>
                            <input type="text" name="name" id="name" placeholder="Enter Name" class="form-control" value="{{ $user->name }}">
                            <p></p>
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Email*</label>
                            <input type="text" name="email" id="email" placeholder="Enter Email" class="form-control" value="{{ $user->email }}">
                            <p></p>
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Designation*</label>
                            <input type="text" name="desgination" id="designation" placeholder="Desgination" class="form-control" value="{{ $user->designation }}">
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Mobile*</label>
                            <input type="text" name="mobile" id="mobile" placeholder="Mobile" class="form-control" value="{{ $user->mobile }}">
                        </div>                        
                    </div>
                    <div class="card-footer  p-4">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                    </form>
                </div>
                
                

                
                
                            
            </div>
        </div>
    </div>
</section>
@endsection


<!--
<script type="text/javascript">
$('#userForm').submit(function(e){
    e.preventDefault()
    $.ajax({
        url :"{{ route('account.updateProfile') }}",
        type : 'put',
        data : $("#userForm").serializeArray(),
        dataType : 'json',
        success : function(responce){
            if(responce.status == true){
                  $("#name").removeClass("is-invalid")
                        .siblings("p")
                        .removeClass("invalid-feedback")
                        .html("");

                        $("#email").removeClass("is-invalid")
                        .siblings("p")
                        .removeClass("invalid-feedback")
                        .html("");

                window.location.href = "{{ route('account.profile') }}";

            
            }else{
                var errors = responce.errors;

                if(errors.name){
                        $("#name").addClass("is-invalid")
                        .siblings("p")
                        .addClass("invalid-feedback")
                        .html(errors.name);
                    }else{
                        $("#name").removeClass("is-invalid")
                        .siblings("p")
                        .removeClass("invalid-feedback")
                        .html("");
                    }
                    // Email ka lia error
                        if(errors.email){
                        $("#email").addClass("is-invalid")
                        .siblings("p")
                        .addClass("invalid-feedback")
                        .html(errors.email);
                    }else{
                        $("#email").removeClass("is-invalid")
                        .siblings("p")
                        .removeClass("invalid-feedback")
                        .html("");
                    }

            }
            
        }
    });
})

</script>-->