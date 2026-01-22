@extends('layouts.app')

@section('content')
<div class="row">

    <div class="col-md-12 mb-3">
        <div class="alert alert-success">
            Welcome, <strong>Admin</strong> 
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <h5>Manage Books</h5>
                <a href="{{ route('admin.books.index') }}" class="btn btn-primary">
                    Go
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <h5>Assign Book</h5>
                <a href="{{ route('admin.books.assign.form') }}" class="btn btn-warning">
                    Assign
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
