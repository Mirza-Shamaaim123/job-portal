@extends('front.layout.app')
@section('main')

<section class="section-5">
    <div class="container my-5">
        <div class="py-lg-2">&nbsp;</div>
        <div class="row d-flex justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0 p-5">
                    <h1 class="h3">Register</h1>
                    <form action="{{ route('account.processRegistration') }}"  name="registrationForm"  id="registrationForm" method="POST">
                         @csrf
                        <div class="mb-3">
                            <label for="" class="mb-2">Name*</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name">
                            <p></p>
                        </div> 
                        <div class="mb-3">
                            <label for="" class="mb-2">Email*</label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="Enter Email">
                            <p></p>
                        </div> 
                        <div class="mb-3">
    <label for="role" class="mb-2">Role*</label>
    <select name="role" id="role" class="form-control">
        <option value="user" selected>User</option>
        <option value="employer">Employer</option>
    </select>
    <p></p>
                        <div class="mb-3">
                            <label for="" class="mb-2">Password*</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password">
                            <p></p>
                        </div> 
                        <div class="mb-3">
                            <label for="" class="mb-2">Confirm Password*</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Enter Password">
                            <p></p>
                        </div> 
                        <button class="btn btn-primary mt-2" type ="submit">Register</button>
                    </form>                    
                </div>
                <div class="mt-4 text-center">
                    <p>Have an account? <a  href="{{ route('account.login') }}">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('custom.js')
<script>
    $("#registrationForm").submit(function(e){
        e.preventDefault();

        $.ajax({
            url : '{{ route("account.processRegistration") }}',
            type : "POST",
            data : $("#registrationForm").serialize(), // ✅ correct spelling
            dataType : "json",
            success : function(response){
                if(response.status === false){ // ✅ ab boolean check ho raha hai
                     var errors = response.errors;
                     if(errors.name){
                         $("#name").addClass("is-invalid")
                         .siblings("p")
                         .addClass("invalid-feedback")
                         .html(errors.name);
                     }
                } else {
                        $("#name").removeClass("is-invalid")
                         .siblings("p")
                         .removeClass("invalid-feedback")
                         .html();
                         window.location.href = "{{ route('account.login') }}";
                     }
                   
                

                }
            }else{
            
            }
    });
</script>
@endsection







<!--$("#registrationForm").submit(function(e){
   //     e.preventDefault();
//        $.ajax({
//            url : '{{ route("account.processRegistration") }}',
//            type : "POST",
//            data : $("#registrationForm").serlializeArray(),
//            dataType : "json",
//            sucess : function(response){
//                if(response.status == "success"){
//                    window.location.href = "{{ route('account.login') }}";
 //               }
                
//            }
//        });
   // })-->



