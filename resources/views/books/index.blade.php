@extends('layouts.app')

@section('content')
<a href="{{ route('books.create') }}" class="btn btn-primary mb-3">Add Book</a>

<table class="table table-bordered">
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Year</th>
        <th>Price</th>
        <th>Actions</th>
    </tr>

    @foreach($books as $book)
    <tr>
        <td>{{ $book->title }}</td>
        <td>{{ $book->author->full_name }}</td>
        <td>{{ $book->publication_year }}</td>
        <td>₹{{ $book->price }}</td>
        <td>
            <a href="{{ route('books.edit',$book) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('books.destroy',$book) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
 <div class="footer">
        Developed by <b>Aiswarya R</b> |
        <a href="https://github.com/AiswaryaR-gokul" target="_blank">
            GitHub
        </a>
    </div>

{{ $books->links() }}
@endsection
