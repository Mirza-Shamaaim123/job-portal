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
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3">
                    @include('admin.sidebar')
                </div>

                <div class="col-lg-9">
                    <div class="card border-0 shadow mb-4">

                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="fs-4 m-3">Jobs</h3>
                            </div>
                            <div style="margin-top: -10px;">

                            </div>

                        </div>
                        <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">Created by</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                     @if ($jobs->isNotEmpty())
                                        @foreach ($jobs as $job)
                                            <tr class="active">
                                                <td>{{ $job->id }}</td>
                                                <td>
                                                    <div class="job-name fw-500">{{ $job->title }}</div>

                                                </td>
                                                <td>{{ $job->user->name }}</td>
                                                <td>
                                                    @if ($job->status == 'active')
                                                        <div class="job-status text-capitalize text-success">Active</div>
                                                    @else
                                                        <div class="job-status text-capitalize text-danger">Block</div>
                                                    @endif
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($job->created_at)->format('d M Y') }}</td>

                                                <td>
                                                    <div class="action-dots float-end">
                                                        <button href="#" class="btn" data-bs-toggle="dropdown"
                                                            aria-expanded="false">
                                                            <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li><a class="dropdown-item"
                                                                    href="{{ route('admin.jobs.edit', $job->id) }}"><i
                                                                        class="fa fa-edit" aria-hidden="true"></i> Edit</a>
                                                            </li>
                                                            <form action="{{ route('admin.jobs.destory', $job->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job?');">
                                                             @csrf
                                                             @method('DELETE')
                                                            <button type="submit" class="dropdown-item">
                                                             <i class="fa fa-trash" aria-hidden="true"></i> Delete
                                                             </button>
                                                            </form>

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
    </section>
@endsection