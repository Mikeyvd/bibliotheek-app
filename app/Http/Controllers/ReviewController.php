<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    
public function create(Book $book)
{
        return view('reviews.create', ['book_id' => $book->id]);
}

public function store(Request $request)
{
    // Validate the request data
    $request->validate([
        'content' => 'required|string',
        // Add any other validation rules as needed
    ]);

    // Create a new review instance
    $review = new Review();
    $review->title = $request->input('title');
    $review->content = $request->input('content');
    $review->user_id = Auth::id(); 
    $review->rating = $request->input('rating');
    $review->book_id = $request->input('book_id'); 

    // Save the review
    $review->save();

    // Redirect back to the book show page with a success message
    return redirect()->route('books.show', $request->input('book_id'))->with('success', 'Review added successfully.');
}
}
