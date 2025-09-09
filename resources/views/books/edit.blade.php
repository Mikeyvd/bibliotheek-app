<!-- resources/views/books/edit.blade.php -->

@extends('layouts.app')

@section('content')
<h1>Edit Book</h1>
<form action="{{ route('books.update', $book->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ $book->title }}">
    </div>
    <div class="form-group">
        <label for="author">Author</label>
        <input type="text" class="form-control" id="author" name="author" value="{{ $book->author }}">
    </div>
    <div class="form-group">
        <label for="publisher">Publisher</label>
        <input type="text" class="form-control" id="publisher" name="publisher" value="{{ $book->publisher }}">
    </div>
    <div class="form-group">
        <label for="publication_date">Publication Date</label>
        <input type="date" class="form-control" id="publication_date" name="publication_date" value="{{ $book->publication_date }}">
    </div>
    <div class="form-group">
        <label for="genre">Genre</label>
        <input type="text" class="form-control" id="genre" name="genre" value="{{ $book->genre }}">
    </div>
    <div class="form-group">
        <label for="availability">Availability</label>
        <select class="form-control" id="availability" name="availability">
            <option value="Available" {{ $book->availability === 'Available' ? 'selected' : '' }}>Available</option>
            <option value="Borrowed" {{ $book->availability === 'Borrowed' ? 'selected' : '' }}>Borrowed</option>
            <option value="Reserved" {{ $book->availability === 'Reserved' ? 'selected' : '' }}>Reserved</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection