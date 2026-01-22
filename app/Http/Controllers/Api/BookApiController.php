<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookApiController extends Controller
{
    
    public function index(Request $request)
    {
        $request->validate([
            'per_page'   => 'integer|min:1|max:100',
            'sort_order' => 'in:asc,desc',
            'search'     => 'nullable|string',
        ]);

        $perPage   = $request->get('per_page', 10);
        $search    = $request->get('search');
        $sortBy    = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSorts = ['id', 'title', 'author', 'isbn', 'status', 'created_at'];
        $sortBy = in_array($sortBy, $allowedSorts) ? $sortBy : 'id';

        $books = Book::when($search, function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            })
            ->orderBy($sortBy, $sortOrder)
            ->paginate($perPage);

        return response()->json([
            'status' => true,
            'data'   => $books->items(),
            'meta'   => [
                'current_page' => $books->currentPage(),
                'per_page'     => $books->perPage(),
                'total'        => $books->total(),
                'last_page'    => $books->lastPage(),
            ],
        ]);
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn'   => 'required|string|unique:books,isbn',
            'status' => 'required|in:available,unavailable',
        ]);

        $book = Book::create($request->only([
            'title', 'author', 'isbn', 'status'
        ]));

        return response()->json([
            'status'  => true,
            'message' => 'Book created successfully',
            'data'    => $book
        ], 201);
    }

  
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Book not found'
            ], 404);
        }

        $request->validate([
            'title'  => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'isbn'   => 'sometimes|required|string|unique:books,isbn,' . $id,
            'status' => 'sometimes|required|in:available,unavailable',
        ]);

        $book->update($request->only([
            'title', 'author', 'isbn', 'status'
        ]));

        return response()->json([
            'status'  => true,
            'message' => 'Book updated successfully',
            'data'    => $book
        ]);
    }

   
    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Book not found'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Book deleted successfully'
        ]);
    }
}
