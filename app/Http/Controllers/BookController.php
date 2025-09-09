<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function getByGenre(Request $request)
    {
        $genre = $request->input('genre');
        $books = Book::where('genre', $genre)->get();
        return view('books.index', compact('books'));
    }
    

    public function show($id)
    {
        $book = Book::findOrFail($id);
        $reviews = Review::where('book_id', $id)->get(); // Get the reviews for the book
        return view('books.show', compact('book', 'reviews'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'publication_date' => 'required|date',
            'genre' => 'required|string|max:255',
            'availability' => 'required|string|in:Available,Borrowed,Reserved',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $book = new Book();
        $book->title = $request->title;
        $book->author = $request->author;
        $book->publisher = $request->publisher;
        $book->publication_date = $request->publication_date;
        $book->genre = $request->genre;
        $book->availability = $request->availability;
        $book->save();

        return redirect()->route('books.index')->with('success', 'Book created successfully.');
    }

    
public function edit($id)
{
    $book = Book::findOrFail($id);
    return view('books.edit', compact('book'));
}

public function update(Request $request, $id)
{
    $book = Book::findOrFail($id);

    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'publisher' => 'required|string|max:255',
        'publication_date' => 'required|date',
        'genre' => 'required|string|max:255',
        'availability' => 'required|string|in:Available,Borrowed,Reserved',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $book->title = $request->title;
    $book->author = $request->author;
    $book->publisher = $request->publisher;
    $book->publication_date = $request->publication_date;
    $book->genre = $request->genre;
    $book->availability = $request->availability;
    $book->save();

    return redirect()->route('books.index')->with('success', 'Book updated successfully.');
}

public function destroy($id)
{
    $book = Book::findOrFail($id);
    $book->delete();

    return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
}


}
