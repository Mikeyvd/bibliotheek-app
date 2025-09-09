<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;

use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function borrow(Request $request, Book $book)
    {
        // Check if the book is available
        if ($book->availability === 'Available') {
            // Update book availability
            $book->availability = 'Borrowed';
            $book->save();

            // Create a new loan
            $loan = new Loan();
            $loan->user_id = auth()->user()->id;
            $loan->book_id = $book->id;
            $loan->loan_date = now();
            $loan->return_date = now();
            $loan->save();

            return redirect()->back()->with('success', 'Book borrowed successfully.');
        }

        return redirect()->back()->with('error', 'The book is not available for borrowing.');
    }
    public function return(Request $request, Loan $loan)
    {
        // Ensure the authenticated user owns the loan
        if ($loan->user_id === auth()->user()->id) {
            // Update book availability
            $book = $loan->book;
            $book->availability = 'Available';
            $book->save();

            // Delete the loan
            $loan->delete();

            return redirect()->back()->with('success', 'Book returned successfully.');
        }

        return redirect()->back()->with('error', 'You are not authorized to return this book.');
    }

    public function reserve(Request $request, Book $book)
{
    // Validate the reservation date
    $request->validate([
        'reservation_date' => 'required|date',
    ]);

    // Create a new reservation
    $reservation = new Loan();
    $reservation->user_id = auth()->id();
    $reservation->book_id = $book->id;
    $reservation->reservation_date = $request->reservation_date;
    $reservation->loan_date = $request->reservation_date;
    $reservation->save();

    return redirect()->back()->with('success', 'Book reserved successfully.');
}
}
