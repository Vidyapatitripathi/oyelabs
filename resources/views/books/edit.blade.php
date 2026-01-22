@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Edit Book</h5>
            </div>

            <div class="card-body">

                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.books.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                   
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title', $book->title) }}"
                            required
                        >
                    </div>

                    {{-- Author --}}
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input
                            type="text"
                            name="author"
                            class="form-control"
                            value="{{ old('author', $book->author) }}"
                            required
                        >
                    </div>

                   
                    <div class="mb-3">
                        <label class="form-label">ISBN</label>
                        <input
                            type="text"
                            name="isbn"
                            class="form-control"
                            value="{{ old('isbn', $book->isbn) }}"
                            required
                        >
                    </div>

                   
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="available" {{ $book->status == 'available' ? 'selected' : '' }}>
                                Available
                            </option>
                            <option value="unavailable" {{ $book->status == 'unavailable' ? 'selected' : '' }}>
                                Unavailable
                            </option>
                        </select>
                    </div>

                   
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
                            Back
                        </a>

                        <button type="submit" class="btn btn-warning">
                            Update Book
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
@endsection
