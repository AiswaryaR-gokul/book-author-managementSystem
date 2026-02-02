@extends('layouts.app')

@section('content')
<h4>Add Book</h4>

<form method="POST" action="{{ route('books.store') }}">
    @csrf

    <input class="form-control mb-2" name="title" placeholder="Title" required>
    <input class="form-control mb-2" name="isbn" placeholder="ISBN" required>
    <input class="form-control mb-2" name="publication_year" placeholder="Publication Year" required>
    <input class="form-control mb-2" name="price" placeholder="Price" required>

    <select class="form-control mb-2" name="author_id" required>
        <option value="">Select Author</option>
        @foreach($authors as $author)
            <option value="{{ $author->id }}">{{ $author->full_name }}</option>
        @endforeach
    </select>

    <textarea class="form-control mb-2" name="description" placeholder="Description"></textarea>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
