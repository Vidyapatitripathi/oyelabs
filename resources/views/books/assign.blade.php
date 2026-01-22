@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow">
            <div class="card-header bg-warning">
                Assign Book to User
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('admin.books.assign') }}">
                    @csrf

                    <div class="mb-3">
                        <label>User</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">-- Select User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Book</label>
                        <select name="book_id" class="form-control" required>
                            <option value="">-- Select Book --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}">{{ $book->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button class="btn btn-warning w-100">
                        Assign Book
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
