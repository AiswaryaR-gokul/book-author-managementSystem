@extends('layouts.app')

@section('content')
<h4>Edit Book</h4>

<form method="POST" action="{{ route('books.update',$book) }}">
    @csrf
    @method('PUT')

    <input class="form-control mb-2" name="title" value="{{ $book->title }}" required>
    <input class="form-control mb-2" name="isbn" value="{{ $book->isbn }}" required>
    <input class="form-control mb-2" name="publication_year" value="{{ $book->publication_year }}" required>
    <input class="form-control mb-2" name="price" value="{{ $book->price }}" required>

    <select class="form-control mb-2" name="author_id" required>
        @foreach($authors as $author)
            <option value="{{ $author->id }}" @selected($author->id==$book->author_id)>
                {{ $author->full_name }}
            </option>
        @endforeach
    </select>

    <textarea class="form-control mb-2" name="description">{{ $book->description }}</textarea>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
