<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'content', 'rating', 'user_id', 'book_id'];

    // Define the relationship with the User model (assuming each review belongs to a user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Define the relationship with the Book model (assuming each review belongs to a book)
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
