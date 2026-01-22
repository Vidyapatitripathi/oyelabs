<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Book;
use Illuminate\Http\Request;

class BookAssignmentController extends Controller
{
    // SHOW ASSIGN FORM
    public function create()
    {
        return view('books.assign', [
            'users' => User::where('role', 'user')->get(),
            'books' => Book::where('status', 'available')->get(),
        ]);
    }

    // SAVE ASSIGNMENT
    public function assign(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $book = Book::findOrFail($request->book_id);

        // Attach book to user
        $user->books()->attach($book->id);

        // Mark book unavailable
        $book->update(['status' => 'unavailable']);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Book assigned successfully');
    }
}
