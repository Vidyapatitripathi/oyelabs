<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::insert([
            [
                'title'  => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn'   => '9780132350884',
                'status' => 'available',
            ],
            [
                'title'  => 'The Pragmatic Programmer',
                'author' => 'Andrew Hunt',
                'isbn'   => '9780201616224',
                'status' => 'available',
            ],
            [
                'title'  => 'Laravel Up & Running',
                'author' => 'Matt Stauffer',
                'isbn'   => '9781492041214',
                'status' => 'available',
            ],
        ]);
    }
}
