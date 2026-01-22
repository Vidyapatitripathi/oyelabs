<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
   
   public function index()
    {
        
        $books = Book::orderBy('id', 'desc')->paginate(3);

        return view('books.index', compact('books'));
    }

    
    public function create()
    {
        return view('books.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn'   => 'required|string|unique:books,isbn',
        ]);

        Book::create([
            'title'  => $request->title,
            'author' => $request->author,
            'isbn'   => $request->isbn,
            'status' => 'available',
        ]);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Book added successfully');
    }

    // Edit book
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn'   => 'required|string|unique:books,isbn,' . $book->id,
        ]);

        $book->update($request->only('title', 'author', 'isbn'));

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Book updated successfully');
    }

    
    public function destroy(Book $book)
    {
        $book->delete();

        return back()->with('success', 'Book deleted successfully');
    }
}
