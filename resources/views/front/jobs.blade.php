@php
    use Illuminate\Support\Str;
@endphp

@extends('front.layout.app')
@section('main')
<section class="section-3 py-5 bg-2 ">
    <div class="container">     
        <div class="row">
            <form action="" name="searchForm" id="searchForm">
    <div class="row align-items-center">
        <div class="col-6">
            <h2>Find Jobs</h2>  
        </div>
        <div class="col-6 text-end">
            <div class="align-end">
                <select name="short" id="short" class="form-control w-auto d-inline-block" onchange="document.getElementById('searchForm').submit()">
                    <option value="">-- Select Sort --</option>
                    <option value="1" {{ Request::get('short') === '1' ? 'selected' : '' }}>Latest</option>
                    <option value="0" {{ Request::get('short') === '0' ? 'selected' : '' }}>Oldest</option>
                </select>
            </div>
        </div>
    </div>
</form>
        </div>

        <div class="row pt-5">
            <div class="col-md-4 col-lg-3 sidebar mb-4">
                <form action="" name="searchForm" id="searchForm">
                <div class="card border-0 shadow p-4">
                    <div class="mb-4">
                        <h2>Keywords</h2>
                        <input value="{{ Request::get('keyword') }}" type="text" name="keyword" id="keyword" placeholder="Keywords" class="form-control">
                    </div>

                    <div class="mb-4">
                        <h2>Location</h2>
                        <input   value="{{ Request::get('location') }}"   type="text" name="location" id="location" placeholder="Location" class="form-control">
                    </div>

                    <div class="mb-4">
                        <h2>Category</h2>
                        <select name="category" id="category" class="form-control">
                            <option value="">Select a Category</option>
                            @if($categories)
                            @foreach($categories as $category)
                            <option {{ Request::get('category') == $category->name ? 'selected' : '' }} value="{{$category->name}}">{{$category->name}}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>                   

                   

                    <div class="mb-4">
                        <h2>Experience</h2>
                        <select name="experience" id="experience" class="form-control">
                            <option value="1" {{ Request::get('experience') == 1 ? 'selected' : '' }} >1 Year</option>
                            <option value="2" {{ Request::get('experience') == 2 ? 'selected' : '' }} >2 Years</option>
                            <option value="3" {{ Request::get('experience') == 3 ? 'selected' : '' }} >3 Years</option>
                            <option value="4" {{ Request::get('experience') == 4 ? 'selected' : '' }} >4 Years</option>
                            <option value="5" {{ Request::get('experience') == 5 ? 'selected' : '' }} >5 Years</option>
                            <option value="6" {{ Request::get('experience') == 6 ? 'selected' : '' }} >6 Years</option>
                            <option value="7" {{ Request::get('experience') == 7 ? 'selected' : '' }} >7 Years</option>
                            <option value="8" {{ Request::get('experience') == 8 ? 'selected' : '' }} >8 Years</option>
                            <option value="9" {{ Request::get('experience') == 9 ? 'selected' : '' }} >9 Years</option>
                            <option value="10" {{ Request::get('experience') == 10 ? 'selected' : '' }} >10 Years</option>
                            <option value="10_plus" {{ Request::get('experience') == '10_plus' ? 'selected' : '' }} >10+ Years</option>
                        </select>
                    </div> 
                    <button type="submit" class="btn btn-primary">Search</button>                   
                </div>
                </form>
            </div>
            <div class="col-md-8 col-lg-9 ">
                <div class="job_listing_area">                    
                    <div class="job_lists">
                    <div class="row">
                        @if($jobs->isNotEmpty())
                        @foreach($jobs as $job)
                         <div class="col-md-4">
                            <div class="card card1    border-0 p-3 shadow mb-4 ">
                                <div class="card-body">
                                    <h3 class="border-0 fs-5 pb-2 mb-0">{{ $job->title }}</h3>
                                    <p>{{ str::words($job->description, 10) }}</p>
                                    <div class="bg-light p-3 border">
                                        <p class="mb-0">
                                            <span class="fw-bolder"><i class="fa fa-map-marker"></i></span>
                                            <span class="ps-1">{{ $job->location }}</span>
                                        </p>
                                        <p class="mb-0">
                                            <span class="fw-bolder"><i class="fa fa-clock-o"></i></span>
                                            <span class="ps-1">{{  $job->jobType->name }}</span>
                                        </p>
                                        <p>Created: {{ $job->created_at }}</p>
                                        
                                        @if(!is_null($job->salary))
                                         <p class="mb-0">
                                            <span class="fw-bolder"><i class="fa fa-usd"></i></span>
                                            <span class="ps-1">{{ $job->salary }}</span>
                                        </p>

                                        @endif
                                       
                                    </div>

                                    <div class="d-grid mt-3">
                                        <a href="{{ route('jobDetail', $job->id) }}" class="btn btn-primary btn-lg">Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <div>
                            {{ $jobs->links() }}
                        </div>
                        @else
                        <div class="col-md-12">
                            <div class="card border-0 p-3 shadow mb-4">
                                <div class="card-body">
                                    <h3 class="border-0 fs-5 pb-2 mb-0">No Job Found</h3>
                                   
                                </div>
                            </div>
                        </div>

                        @endif
                       
                        
 
                                                 
                    </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
    $(#searchForm).submit(function(e){
    e.preventDefault();
    var url = "{{ route('jobs') }}?";
    var keyword = $("#keyword").val();
    var location = $("#location").val();
    var category = $("#category").val();
    var experience = $("#experience").val();
   // var sort = $("#sort").val();
    console.log("Sort value: ", $("#sort").val());
   
     // if keyword is not empty
    if(keyword != ""){
        url += '&keyword='+keyword;
    }
    // if keyword is not empty
    if(location != ""){
        url += '&location='+location;
    }
     // if category is not empty
    if(category != ""){
        url += '&category='+category;
    }
    // if experience is not empty
    
    if(experience != ""){
        url += '&experience='+experience;
    }
    if(sort){
        url += '&sort='+sort;
    }
    
    
    window.location.href = url;
    
})
</script>
@endsection
