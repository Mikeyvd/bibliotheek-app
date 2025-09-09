<!-- resources/views/books/show.blade.php -->

@extends('layouts.app')

@section('content')
<h1>{{ $book->title }}</h1>
<p><strong>Author:</strong> {{ $book->author }}</p>
<p><strong>Publisher:</strong> {{ $book->publisher }}</p>
<p><strong>Publication Date:</strong> {{ $book->publication_date }}</p>
<p><strong>Genre:</strong> {{ $book->genre }}</p>
<p><strong>Availability:</strong> {{ $book->availability }}</p>

@if(auth()->id() === $book->user_id)
<form action="{{ route('books.return', $book->id) }}" method="POST">
    @csrf
    @method('PUT')
    <button type="submit" class="btn btn-primary">Return Book</button>
</form>
@endif

<form action="{{ route('books.reserve', $book->id) }}" method="POST">
    @csrf
    <label for="reservation_date">Reservation Date:</label>
    <input type="date" id="reservation_date" name="reservation_date" required>
    <button type="submit">Reserve</button>
</form>


<!-- Display the borrow button if the book is available -->
@if ($book->availability == 'Available')
<form action="{{ route('books.borrow', $book->id) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-primary">Borrow</button>
</form>
@else
<p>This book is not available for borrowing right nowx.</p>
@endif
<h2>Standing Reservations</h2>
<h3>Note: Please return the book before the first upcoming reservation date. </h3>
@if ($book->loans->isNotEmpty())
<table class="table">
    <thead>
        <tr>
            <th>Reservation Dates</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($book->loans as $loan)
        <tr>
            <td>{{ $loan->reservation_date }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>No reservations for this book.</p>
@endif

<h2>Reviews:</h2>
<a href="{{ route('reviews.create', ['book' => $book->id]) }}" class="btn btn-primary">Leave a Review</a>
    <div class="container">
        <div class="row">
            @foreach ($reviews as $review)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $review->title }}</h5>
                        <p class="card-text">{{ $review->content }}</p>
                        <p class="card-text">Rating: {{ $review->rating }}</p>
                        <p class="card-text">
                            <small class="text-muted">
                                Reviewed on: {{ $review->created_at }}
                            </small>
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection