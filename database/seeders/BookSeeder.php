<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '9780743273565',
                'genre' => 'Classic Literature',
                'status' => 'available',
                'published_year' => 1925,
                'description' => 'A story of wealth, love, and the American Dream in the 1920s.'
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '9780061120084',
                'genre' => 'Fiction',
                'status' => 'available',
                'published_year' => 1960,
                'description' => 'A profound exploration of racial injustice and moral growth in the American South.'
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '9780451524935',
                'genre' => 'Dystopian',
                'status' => 'available',
                'published_year' => 1949,
                'description' => 'A chilling portrayal of a totalitarian society and the struggle for individual freedom.'
            ],
            [
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'isbn' => '9780547928227',
                'genre' => 'Fantasy',
                'status' => 'available',
                'published_year' => 1937,
                'description' => 'The epic adventure of Bilbo Baggins as he journeys to reclaim a lost kingdom.'
            ],
            [
                'title' => 'Sapiens: A Brief History of Humankind',
                'author' => 'Yuval Noah Harari',
                'isbn' => '9780062316097',
                'genre' => 'History / Non-fiction',
                'status' => 'available',
                'published_year' => 2011,
                'description' => 'A survey of the history of humankind from the evolution of archaic human species.'
            ],
            [
                'title' => 'The Da Vinci Code',
                'author' => 'Dan Brown',
                'isbn' => '9780307474278',
                'genre' => 'Thriller / Mystery',
                'status' => 'available',
                'published_year' => 2003,
                'description' => 'A murder in the Louvre and clues in Da Vinci paintings lead to a religious mystery.'
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'genre' => 'Technology / Programming',
                'status' => 'available',
                'published_year' => 2008,
                'description' => 'A handbook of agile software craftsmanship.'
            ],
            [
                'title' => 'Becoming',
                'author' => 'Michelle Obama',
                'isbn' => '9781524763138',
                'genre' => 'Biography / Memoir',
                'status' => 'available',
                'published_year' => 2018,
                'description' => 'The deeply personal reckoning of a woman of soul and substance.'
            ],
            [
                'title' => 'Dune',
                'author' => 'Frank Herbert',
                'isbn' => '9780441172719',
                'genre' => 'Science Fiction',
                'status' => 'available',
                'published_year' => 1965,
                'description' => 'Set in a far-future interstellar society, exploring themes of politics and religion.'
            ],
            [
                'title' => 'Thinking, Fast and Slow',
                'author' => 'Daniel Kahneman',
                'isbn' => '9780374275631',
                'genre' => 'Psychology',
                'status' => 'available',
                'published_year' => 2011,
                'description' => 'Explores the two systems that drive the way we think.'
            ],
        ];

        foreach ($books as $book) {
            \App\Models\Book::firstOrCreate(['isbn' => $book['isbn']], $book);
        }
    }
}
