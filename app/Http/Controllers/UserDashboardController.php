<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;

class UserDashboardController extends Controller
{
    public function index()
    {
        $books = auth()->user()->books;

        return view('dashboard.user', compact('books'));
    }
}
