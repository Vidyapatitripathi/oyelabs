@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">

        
        <div class="alert alert-info shadow-sm">
            Welcome <strong>{{ auth()->user()->name }}</strong> 
        </div>

        <div class="card shadow">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">My Assigned Books</h5>
            </div>

            <div class="card-body">

                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

               
                @if($books->isEmpty())
                    <div class="alert alert-warning text-center">
                        <strong>No books assigned yet.</strong><br>
                        Please contact the admin.
                    </div>
                @else
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>ISBN</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($books as $index => $book)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>{{ $book->isbn }}</td>
                                    <td>
                                        <span class="badge bg-danger">
                                            Assigned
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            </div>
        </div>

    </div>
</div>
@endsection
