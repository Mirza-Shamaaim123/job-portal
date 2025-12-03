{{-- {{-- @extends('front.layout.app')
@section('main')
<div class="container py-5">
    <h3>Applicants for: {{ $job->title }}</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Applicant Name</th>
                <th>Email</th>
                <th>Applied On</th>
                <th>CV</th>
            </tr>
        </thead>
        <tbody>
            @foreach($job->applications as $application)
            <tr>
                <td>{{ $application->name }}</td>
                <td>{{ $application->email }}</td>
                <td>{{ \Carbon\Carbon::parse($application->applied_date)->format('d M Y') }}</td>
                <td>
                    <a href="{{ asset('storage/uploads/cv/' . $application->cv) }}" 
                       class="btn btn-sm btn-success" 
                       target="_blank" download>
                        Download CV
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection --}}
{{-- <h3>Applicants</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Applicant Name</th>
            <th>Email</th>
            <th>Applied On</th>
            <th>CV</th>
            <th>Job Title</th>
        </tr>
    </thead>
    <tbody>
        @foreach($jobs as $Job)
        <tr>
            <td>{{ $job->user->name }}</td>
            <td>{{ $job->user->email }}</td>
            <td>{{ \Carbon\Carbon::parse($job->applied_date)->format('d M Y') }}</td>
            <td>
                @if($application->cv)
                    <a href="{{ asset('storage/uploads/cv/' . $job->cv) }}" class="btn btn-sm btn-success" target="_blank" download>
                        Download CV
                    </a>
                @else
                    N/A
                @endif
            </td>
            <td>{{ $job->job->title }}</td>
        </tr>
        @endforeach
    </tbody>
</table>  --}}


@extends('front.layout.app')

@section('main')
<div class="container py-5">
    <h3>Applicants for: {{ $job->title }}</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Applicant Name</th>
                <th>Email</th>
                <th>Applied On</th>
                <th>CV</th>
            </tr>
        </thead>
        <tbody>
            @forelse($job->applications as $application)
                <tr>
                    <td>{{ $application->user->name }}</td>
                    <td>{{ $application->user->email }}</td>
                    <td>{{ \Carbon\Carbon::parse($application->applied_date)->format('d M Y') }}</td>
                    <td>
                        @if($application->cv)
                            <a href="{{ asset('storage/uploads/cv/' . $application->cv) }}" 
                               class="btn btn-sm btn-success" 
                               target="_blank" download>
                                Download CV
                            </a>
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No applicants yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

