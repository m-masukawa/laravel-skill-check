<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Resources\BookResource;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {

        $books = Book::with('category')->get();
        return BookResource::collection($books);
    }

    public function store(StoreBookRequest $request)
    {

        $book = Book::create($request->validated());
        
        return (new BookResource($book))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Book $book)
    {
        $book->load('category');
        return new BookResource($book);
    }

    public function update(UpdateBookRequest $request, Book $book)
    {
        $book->update($request->validated());
        
        return new BookResource($book);
    }

    public function destroy(Book $book)
    {
        $book->delete();
        
        return response()->noContent();
    }
}