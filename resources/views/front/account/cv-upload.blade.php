@extends('front.layout.app')
@section('main')
<div class="container py-5">
    <h2>Apply for: {{ $job->title }}</h2>

    <form action="{{ route('applyJob') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="job_id" value="{{ $job->id }}">

       

        <div class="mb-3">
            <label>Your Name</label>
            <input type="text" name="name" class="form-control" value="{{ Auth::user()->name ?? '' }}" required>
        </div>
             
        <div class="mb-3">
            <label>Your Email</label>
            <input type="email" name="email" class="form-control" value="{{ Auth::user()->email ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label>Upload CV</label>
            <input type="file" name="cv" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Submit Application</button>
    </form>
</div>
@endsection
