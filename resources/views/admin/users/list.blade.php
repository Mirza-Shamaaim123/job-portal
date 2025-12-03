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
                                <h3 class="fs-4 m-3">All Users</h3>
                            </div>
                            <div style="margin-top: -10px;">

                            </div>

                        </div>
                        <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Mobile</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @if ($users->isNotEmpty())
                                    
                                        @foreach ($users as $user)
                                            <tr class="active">
                                                <td>{{ $user->id }}</td>
                                                <td>
                                                    <div class="job-name fw-500">{{ $user->name }}</div>

                                                </td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->mobile }}</td>

                                                <td>
                                                    <div class="action-dots float-end">
                                                        <button href="#" class="btn" data-bs-toggle="dropdown"
                                                            aria-expanded="false">
                                                            <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li><a class="dropdown-item"
                                                                    href="{{ route('admin.users.edit', $user->id) }}"><i
                                                                        class="fa fa-edit" aria-hidden="true"></i> Edit</a>
                                                            </li>
                                                            <form action="{{ route('admin.users.destory', $user->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <li><a class="dropdown-item"
                                                                    href=""><i
                                                                        class="fa fa-edit" aria-hidden="true"></i> Delete</a>
                                                            </li>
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
                            {{ $users->links() }}

                        </div>
                    </div>

                </div>
            </div>
        </div>
        </div>
    </section>
@endsection



@section('customJs')
    {{-- <script>
    function deleteUser(id) {
        if (confirm('Are You sure you want to delete?')) {
            var url = "{{ route('admin.users.destory', ':id') }}";
            url = url.replace(':id', id);

            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function(response) {
                    if(response.status){
                        alert('User Deleted Successfully');
                        location.reload(); // Refresh page to reflect changes
                    } else {
                        alert('User Not Found');
                    }
                },
                error: function() {
                    alert('Error processing request');
                }
            });
        }
    }
</script>  --}}

@endsection
