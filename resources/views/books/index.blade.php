<!-- resources/views/books/index.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <center>
        <h1>BiblioMike</h1>
        <h2>Book Library - All Books</h2>
    </center>
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="text-end">
                <a href="{{ route('profile') }}" class="btn btn-primary">Profile</a>
                @auth
                @if(auth()->user()->role === 'admin')
                <a href="/books/create" class="btn btn-primary">Add Book</a>
                <a href="/admin" class="btn btn-primary">Admin</a>
                @endif
                @endauth
            </div>
        </div>
    </div>

    <div class="col-md-6 offset-md-3">
    <form action="{{ url('/books/genre') }}" method="GET" id="genreForm">
        <select name="genre" id="genreFilter" class="form-select" aria-label="Select Genre" onchange="document.getElementById('genreForm').submit()">
            <option value="">All genres</option>
            <option value="Fiction">Fiction</option>
            <option value="Non-fiction">Non-fiction</option>
            <option value="Fantasy">Fantasy</option>
            <option value="Thriller">Thriller</option>
            <option value="Adventure">Adventure</option>
        </select>
    </form>
</div>

<script>
    // Get the genre parameter from the URL
    const urlParams = new URLSearchParams(window.location.search);
    const genreParam = urlParams.get('genre');

    // Set the selected option in the dropdown menu
    if (genreParam) {
        document.getElementById('genreFilter').value = genreParam;
    }
    // Function to handle form submission
    function submitForm() {
        const selectedGenre = document.getElementById('genreFilter').value;
        if (selectedGenre === "") {
            window.location.href = "{{ route('books.index') }}"; // Redirect to /Books route when "All genres" is selected
        }
    }
</script>



    <div class="container">
        <div class="row">
            @foreach ($books as $book)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text">Author: {{ $book->author }}</p>
                        <p class="card-text">Publisher: {{ $book->publisher }}</p>
                        <p class="card-text">Genre: {{ $book->genre }}</p>
                        <p class="card-text">Availability: {{ $book->availability }}</p>
                        <p class="card-text">
                            <small class="text-muted">
                                Publication Date: {{ $book->publication_date }}
                            </small>
                        </p>
                        @auth
                        @if(auth()->user()->role === 'admin')

                        <a href="/books/edit/{{ $book->id }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete Book</button>
                        </form>
                        @endif
                        @endauth
                        <a href="/books/show/{{ $book->id }}" class="btn btn-primary">Show</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection